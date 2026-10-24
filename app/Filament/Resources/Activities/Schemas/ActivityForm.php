<?php

namespace App\Filament\Resources\Activities\Schemas;

use App\Models\Activity;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class ActivityForm {
    public static function configure(Schema $schema, bool $includeTerritory = true): Schema {
        return $schema
            ->columns(1)
            ->components([
                Select::make('territory_id')
                    ->label('Territory')
                    ->relationship('territory', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->visible($includeTerritory),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->unique(
                        table: Activity::class,
                        column: 'name',
                        ignoreRecord: true,
                        modifyRuleUsing: function (Unique $rule, Get $get, TextInput $component) use ($includeTerritory): Unique {
                            $territoryId = $includeTerritory
                                ? $get('territory_id')
                                : $component->getLivewire()->getOwnerRecord()->getKey();

                            return $rule->where(
                                fn ($query) => $query->where('territory_id', $territoryId),
                            );
                        },
                    ),
                TextInput::make('kph')
                    ->label('KPH')
                    ->integer()
                    ->minValue(0)
                    ->default(0)
                    ->required()
                    ->rules(['integer', 'min:0']),
                Textarea::make('notes')
                    ->rows(3)
                    ->nullable()
                    ->helperText('Important additional information about this activity.'),
            ]);
    }
}
