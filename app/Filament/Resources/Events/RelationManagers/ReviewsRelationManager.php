<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\Event;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Filters\SelectFilter;

class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';

    protected static ?string $title = 'Avis des participants';

    public static function canViewForRecord(Model $ownerRecord, $pageClass): bool
    {
        /** @var Event $ownerRecord */
        return $ownerRecord && (bool) $ownerRecord->is_public;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('rating')
            ->columns([
                // Nom du guest via la relation
                TextColumn::make('guest.user_name')
                    ->label('Participant')
                    ->searchable()
                    ->sortable(),

                // Affichage de la note avec badge coloré (comme tes invitations)
                TextColumn::make('rating')
                    ->label('Note / 5')
                    ->badge()
                    ->color(fn(int $state): string => match (true) {
                        $state >= 4 => 'success', // Vert
                        $state >= 3 => 'warning', // Orange
                        default => 'danger',      // Rouge
                    })
                    ->icon('heroicon-m-star')
                    ->sortable(),

                TextColumn::make('comment')
                    ->label('Commentaire')
                    ->limit(50)
                    ->searchable()
                    ->wrap(),

                TextColumn::make('created_at')
                    ->label('Publié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                // Optionnel : filtre pour voir uniquement les mauvaises notes
                SelectFilter::make('rating')
                    ->options([
                        '1' => '1 Étoile',
                        '2' => '2 Étoiles',
                        '3' => '3 Étoiles',
                        '4' => '4 Étoiles',
                        '5' => '5 Étoiles',
                    ]),
            ])
            ->headerActions([
                // On ne met pas de CreateAction car les avis sont créés par les utilisateurs via le mail
            ])
            ->actions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
    /**
     * Si tu veux restreindre les avis affichés à ceux de l'utilisateur connecté (organisateur)
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->latest();
        $user = auth()->user();

        if ($user && $user->isAdmin()) {
            return $query;
        }

        return $query;
    }
}