<?php

namespace App\Filament\Resources\Dinks\Schemas;

use Filament\Infolists\Components\CodeEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Illuminate\Support\Facades\Storage;
use Phiki\Grammar\Grammar;

class DinkInfolist {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Event')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('type')
                            ->badge()
                            ->placeholder('-'),
                        TextEntry::make('content')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('player_name'),
                        TextEntry::make('account_type')
                            ->badge(),
                        IconEntry::make('seasonal_world')
                            ->boolean(),
                        TextEntry::make('world')
                            ->numeric()
                            ->placeholder('-'),
                        TextEntry::make('region_id')
                            ->numeric()
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->dateTime(),
                    ]),
                Section::make('Clan & Discord')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('clan_name')
                            ->placeholder('-'),
                        TextEntry::make('group_iron_clan_name')
                            ->label('GIM clan')
                            ->placeholder('-'),
                        TextEntry::make('discord_user_name')
                            ->placeholder('-'),
                        TextEntry::make('discord_user_id')
                            ->placeholder('-'),
                        TextEntry::make('discord_user_avatar_hash')
                            ->placeholder('-'),
                        TextEntry::make('dink_account_hash')
                            ->label('Account hash')
                            ->columnSpanFull(),
                    ]),
                Section::make('Payloads')
                    ->collapsed()
                    ->schema([
                        CodeEntry::make('extra')
                            ->grammar(Grammar::Json)
                            ->copyable()
                            ->columnSpanFull(),
                        CodeEntry::make('embeds')
                            ->grammar(Grammar::Json)
                            ->copyable()
                            ->columnSpanFull(),
                    ]),
                Section::make('Image')
                    ->columnSpanFull()
                    ->schema([
                        ImageEntry::make('image_path')
                            ->hiddenLabel()
                            ->disk('dink')
                            ->checkFileExistence(false)
                            ->columnSpanFull()
                            ->imageHeight('auto')
                            ->imageWidth('100%')
                            ->extraImgAttributes([
                                'class' => 'cursor-pointer !max-w-full !object-contain',
                                'alt' => 'Dink image',
                            ])
                            ->url(fn (?string $state): ?string => filled($state)
                                ? Storage::disk('dink')->temporaryUrl($state, now()->addMinutes(30))
                                : null)
                            ->openUrlInNewTab()
                            ->placeholder('No image attached'),
                    ])
                    ->visible(fn ($record): bool => filled($record?->image_path)),
            ]);
    }

    private static function formatJsonState(mixed $state): string {
        if (is_string($state)) {
            $decoded = json_decode($state, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $state = $decoded;
            } else {
                return $state;
            }
        }

        return json_encode($state ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: '[]';
    }
}
