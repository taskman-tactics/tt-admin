<?php

namespace App\Filament\Resources\Regions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RegionForm {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('discord_section_id')
                    ->label('Discord section ID')
                    ->maxLength(255)
                    ->nullable()
                    ->unique(ignoreRecord: true),
            ]);
    }
}
