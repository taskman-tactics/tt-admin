<?php

namespace App\Filament\Resources\BankScreenshotTypes\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BankScreenshotTypeForm {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Textarea::make('instructions')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),
            ]);
    }
}
