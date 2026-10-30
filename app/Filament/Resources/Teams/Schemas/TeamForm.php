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
                        TextInput::make('discord_section_id')
                            ->label('Discord section ID')
                            ->maxLength(255)
                            ->nullable(),
                        TextInput::make('tasker_submissions_discord_channel_id')
                            ->label('Tasker submissions channel ID')
                            ->maxLength(255)
                            ->nullable(),
                        TextInput::make('bank_screenshots_discord_channel_id')
                            ->label('Bank screenshots channel ID')
                            ->maxLength(255)
                            ->nullable(),
                        TextInput::make('points')

                            ->integer()
                            ->minValue(0)
                            ->required(),
                        TextInput::make('troops')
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
                            ->directory('teams/icons')
                            ->nullable(),
                        FileUpload::make('avatar_url')
                            ->label('Avatar')
                            ->image()
                            ->directory('teams/avatars')
                            ->nullable(),
                    ]),
            ]);
    }
}
