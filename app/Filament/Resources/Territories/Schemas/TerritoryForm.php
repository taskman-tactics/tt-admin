<?php

namespace App\Filament\Resources\Territories\Schemas;

use App\Models\Territory;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class TerritoryForm {
    public static function configure(Schema $schema, bool $includeRegion = true): Schema {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Identity')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('region_id')
                            ->label('Region')
                            ->relationship('region', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->visible($includeRegion),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation): void {
                                if ($operation !== 'create') {
                                    return;
                                }

                                if (filled($get('slug'))) {
                                    return;
                                }

                                $set('slug', Str::slug((string) $state));
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->unique(table: Territory::class, column: 'slug', ignoreRecord: true)
                            ->helperText('Lowercase kebab-case. Stable when the name changes.')
                            ->mutateStateForValidationUsing(self::slugForCreate(...))
                            ->dehydrateStateUsing(self::slugForCreate(...)),
                        TextInput::make('discord_channel_id')
                            ->label('Discord channel ID')
                            ->maxLength(255)
                            ->nullable()
                            ->unique(ignoreRecord: true),
                    ]),
                Section::make('Hitpoints')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextInput::make('base_hitpoints')
                            ->label('Base')
                            ->integer()
                            ->minValue(0)
                            ->required()
                            ->rules([
                                'integer',
                                'min:1',
                                fn (Get $get): string => 'lte:'.(int) $get('max_hitpoints'),
                            ]),
                        TextInput::make('max_hitpoints')
                            ->label('Max')
                            ->integer()
                            ->minValue(0)
                            ->required()
                            ->rules([
                                'integer',
                                'min:1',
                                fn (Get $get): string => 'gte:'.(int) $get('base_hitpoints'),
                            ]),
                        TextInput::make('current_hitpoints')
                            ->label('Current')
                            ->integer()
                            ->minValue(0)
                            ->hiddenOn('create')
                            ->dehydrated(fn (string $operation): bool => $operation === 'edit')
                            ->required(fn (string $operation): bool => $operation === 'edit')
                            ->rules([
                                'integer',
                                'min:0',
                                fn (Get $get): string => 'lte:'.(int) $get('max_hitpoints'),
                            ]),
                    ]),
                Section::make('Holding')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('captured_by_team_id')
                            ->label('Holder')
                            ->relationship('capturedBy', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->requiredWith('captured_at')
                            ->live()
                            ->afterStateUpdated(function (Set $set, mixed $state): void {
                                $set(
                                    'captured_at',
                                    filled($state) ? now()->format('Y-m-d H:i') : null,
                                );
                            }),
                        DateTimePicker::make('captured_at')
                            ->seconds(false)
                            ->nullable()
                            ->requiredWith('captured_by_team_id'),
                        DateTimePicker::make('last_awarded_points_at')
                            ->label('Last awarded points at')
                            ->seconds(false)
                            ->nullable()
                            ->readOnly()
                            ->saved(false)
                            ->hiddenOn('create'),
                        DateTimePicker::make('last_reinforcement_tick_processed_at')
                            ->label('Last reinforcement tick processed at')
                            ->seconds(false)
                            ->nullable()
                            ->readOnly()
                            ->saved(false)
                            ->hiddenOn('create'),
                    ]),
                Section::make('Adjacency')
                    ->description('Borders are bidirectional: selecting a neighbor also marks this territory from their side.')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('adjacentTerritories')
                            ->label('Adjacent territories')
                            ->relationship(
                                name: 'adjacentTerritories',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->orderBy('name'),
                                ignoreRecord: true,
                            )
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->hiddenOn('create')
                            ->saveRelationshipsUsing(function (Select $component): void {
                                /** @var Territory $record */
                                $record = $component->getRecord();

                                $record->syncAdjacentTerritories(Arr::wrap($component->getState() ?? []));
                            }),
                    ]),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function mutateCreateData(array $data): array {
        if (blank($data['slug'] ?? null)) {
            $data['slug'] = Str::slug((string) ($data['name'] ?? ''));
        }

        $data['current_hitpoints'] = $data['base_hitpoints'];

        return $data;
    }

    private static function slugForCreate(?string $state, Get $get, string $operation): ?string {
        if ($operation !== 'create' || filled($state)) {
            return $state;
        }

        $slug = Str::slug((string) $get('name'));

        return filled($slug) ? $slug : $state;
    }
}
