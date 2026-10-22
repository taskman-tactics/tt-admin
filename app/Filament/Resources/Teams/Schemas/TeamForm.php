<?php

namespace App\Filament\Resources\Teams\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeamForm {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Details')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        ColorPicker::make('color')
                            ->required(),
                        TextInput::make('discord_role_id')
                            ->label('Discord role ID')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('points')
                            ->integer()
                            ->minValue(0)
                            ->required(),
                    ]),
                Section::make('Images')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('icon_url')
                            ->label('Icon')
                            ->image()
                            ->disk('images')
                            ->directory('teams/icons')
                            ->nullable(),
                        FileUpload::make('avatar_url')
                            ->label('Avatar')
                            ->image()
                            ->disk('images')
                            ->directory('teams/avatars')
                            ->nullable(),
                    ]),
            ]);
    }
}
