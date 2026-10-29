<?php

namespace App\Filament\Resources\Modifiers\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ModifierForm {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('label')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->rows(3)
                    ->nullable()
                    ->columnSpanFull(),
                TextInput::make('additional_roll')
                    ->nullable()
                    ->maxLength(255),
            ]);
    }
}
