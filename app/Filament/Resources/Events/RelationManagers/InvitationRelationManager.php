<?php

namespace App\Filament\Resources\Events\RelationManagers;

use Filament\Actions\AssociateAction;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Mail\EventInvitationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Model;
use App\Models\Event;
use App\Models\Invitation;

class InvitationRelationManager extends RelationManager
{
    protected static string $relationship = 'invitations';

    public static function canViewForRecord(Model $ownerRecord, $pageClass): bool{
        /** @var Event $ownerRecord */
        return $ownerRecord &&! $ownerRecord->is_public;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('email'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('email')
            ->columns([
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge() // Transforme le texte en badge coloré
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'gray',      // Gris pour en attente
                        'declined' => 'danger',   // Rouge pour refusé
                        'accepted' => 'success',  // Vert pour accepté (ou 'confirmed')
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'declined' => 'Déclinée',
                        'accepted' => 'Confirmée',
                        default => $state,
                    }),

                TextColumn::make('created_at')
                    ->label('Envoyée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Inviter quelqu\'un')
                    ->modalHeading('Nouvelle invitation')
                    // C'est ici qu'on déclenche l'envoi juste après la création en base
                    ->after(function (Invitation $record) {
                        Mail::to($record->email)->send(new EventInvitationMail($record));
                    }),

                AssociateAction::make()
                    ->label('Associer une invitation existante'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}
