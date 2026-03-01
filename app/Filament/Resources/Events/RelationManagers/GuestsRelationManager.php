<?php

namespace App\Filament\Resources\Events\RelationManagers;

use Illuminate\Database\Eloquent\Builder;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use pxlrbt\FilamentExcel\Columns\Column;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GuestsRelationManager extends RelationManager
{
    protected static string $relationship = 'guests';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('parent_id')
                    ->numeric(),
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
                Select::make('status')
                    ->options(['confirmed' => 'Confirmed', 'declined' => 'Declined'])
                    ->default('confirmed')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                Textarea::make('dietary_info')
                    ->columnSpanFull(),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('parent_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('first_name'),
                TextEntry::make('last_name'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('dietary_info')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('last_name') // On met le nom de famille ici
            ->columns([
                // On peut retirer 'parent_id' ou 'id_event' des colonnes car on est déjà 
                // DANS l'événement, donc on sait de quel événement il s'agit.
                TextColumn::make('first_name')
                    ->label('Prénom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('last_name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'confirmed' => 'success',
                        'declined' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'confirmed' => 'Confirmé',
                        'declined' => 'Décliné',
                    ])
            ])
            ->headerActions([
                CreateAction::make(),

                ExportAction::make()->exports([
                    ExcelExport::make()
                        ->fromTable()
                        ->withFilename(fn($livewire) => 'guests-' . $livewire->getOwnerRecord()->title)
                        ->withColumns([
                            Column::make('first_name')->heading('Prénom'),
                            Column::make('last_name')->heading('Nom'),
                            Column::make('email')->heading('Email'),
                            Column::make('status')->heading('Statut'),
                            Column::make('dietary_info')->heading('Infos Diététiques'),
                            Column::make('parent.last_name')
                                ->heading('Accompagnateur')
                                ->formatStateUsing(
                                    fn($record) => $record->parent
                                    ? "{$record->parent->first_name} {$record->parent->last_name}"
                                    : 'Aucun'
                                ),
                        ]),
                ])
                    ->label('Exporter la liste')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DissociateAction::make(), // Importé en haut
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected function getEloquentQuery(): Builder
    {
        // On récupère le record (l'Event) propriétaire de cette relation
        $ownerRecord = $this->getOwnerRecord();

        // Si l'événement parent n'appartient pas à l'utilisateur connecté, 
        // on renvoie une requête vide (0 résultat)
        if ($ownerRecord && $ownerRecord->user_id !== auth()->id()) {
            return parent::getEloquentQuery()->whereRaw('1 = 0');
        }

        return parent::getEloquentQuery();
    }
}