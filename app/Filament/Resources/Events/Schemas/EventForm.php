<?php

namespace App\Filament\Resources\Events\Schemas;

use Directory;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\HtmlString;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('events')
                    ->visibility('public')
                    ->preserveFilenames(),
                TextInput::make('location'),
                DateTimePicker::make('start_time')
                    ->required(),
                DateTimePicker::make('end_time'),
                TextInput::make('max_participants')
                    ->numeric(),
                TextInput::make('max_plus_ones')
                    ->numeric(),
                Toggle::make('is_public')
                    ->required(),
                Placeholder::make('slots_status')
                    ->label('État des inscriptions')
                    ->visible(fn($record) => $record && !is_null($record->remaining_slots))
                    ->content(function ($record) {
                        $confirmed = $record->guests()->where('status', 'confirmed')->count();
                        $max = $record->max_participants;
                        $remaining = $record->remaining_slots;

                        // Ici, on est sûr que $remaining n'est pas null grâce au ->visible() au-dessus
                        $color = $remaining <= 5 ? 'red' : 'green';

                        return new HtmlString("
            <div class='text-sm'>
                <span class='font-bold'>$confirmed</span> inscrits sur <span class='font-bold'>$max</span> places.
                <br>
                <span style='color: $color; font-weight: bold;'>Il reste $remaining places.</span>
            </div>
        ");
                    })
                    ->columnSpanFull(),
            ]);
    }
}
