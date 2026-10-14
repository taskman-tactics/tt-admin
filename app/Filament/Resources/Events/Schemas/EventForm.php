<?php

namespace App\Filament\Resources\Events\Schemas;

use App\Enums\EventType;
use App\Enums\PlayerType;
use App\Models\Event;
use App\Models\Player;
use App\Models\Team;
use App\Models\Territory;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class EventForm
{
    public const string ContextResource = 'resource';

    public const string ContextTerritory = 'territory';

    public const string ContextTeam = 'team';

    public const string ContextPlayer = 'player';

    public static function configure(Schema $schema, string $context = self::ContextResource): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                ToggleButtons::make('type')
                    ->options(self::typeOptions($context))
                    ->inline()
                    ->live()
                    ->required()
                    ->default($context === self::ContextTeam ? EventType::Points->value : null)
                    ->disabledOn('edit')
                    ->dehydrated()
                    ->hidden($context === self::ContextTeam)
                    ->dehydratedWhenHidden($context === self::ContextTeam)
                    ->afterStateUpdated(function (Set $set): void {
                        $set('actor_id', null);
                        $set('task_id', null);
                        $set('target_id', null);
                        $set('details.delta', null);
                        $set('details.reason', null);
                    })
                    ->rules([
                        fn ($livewire): Closure => function (string $attribute, mixed $value, Closure $fail) use ($context, $livewire): void {
                            if ($context !== self::ContextTerritory || ! self::isType($value, EventType::Capture)) {
                                return;
                            }

                            $owner = $livewire instanceof RelationManager ? $livewire->getOwnerRecord() : null;

                            if ($owner instanceof Territory && $owner->fresh()->current_hitpoints !== 0) {
                                $fail('Capture requires a territory with 0 hitpoints.');
                            }
                        },
                    ]),
                Select::make('actor_id')
                    ->label(fn (Get $get): string => self::isType($get('type'), EventType::Points) ? 'Team' : 'Contestant')
                    ->options(fn (Get $get): array => self::actorOptions($get('type')))
                    ->searchable()
                    ->preload()
                    ->required(fn (Get $get): bool => filled($get('type')))
                    ->visible(fn (Get $get): bool => ! in_array($context, [self::ContextPlayer, self::ContextTeam], true) && filled($get('type')))
                    ->rules([
                        fn (Get $get): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                            if (self::isType($get('type'), EventType::Attack) || self::isType($get('type'), EventType::Capture)) {
                                $isContestant = Player::query()
                                    ->whereKey($value)
                                    ->where('type', PlayerType::Contestant)
                                    ->exists();

                                if (! $isContestant) {
                                    $fail('The selected contestant is invalid.');
                                }
                            }

                            if (self::isType($get('type'), EventType::Points) && ! Team::query()->whereKey($value)->exists()) {
                                $fail('The selected team is invalid.');
                            }
                        },
                    ]),
                Section::make('Attack')
                    ->visible(fn (Get $get): bool => self::isType($get('type'), EventType::Attack))
                    ->schema([
                        Select::make('task_id')
                            ->label('Task')
                            ->relationship(
                                'task',
                                'name',
                                modifyQueryUsing: function (Builder $query, $livewire) use ($context): void {
                                    if ($context !== self::ContextTerritory || ! $livewire instanceof RelationManager) {
                                        return;
                                    }

                                    $owner = $livewire->getOwnerRecord();

                                    if ($owner instanceof Territory) {
                                        $query->whereHas(
                                            'activity',
                                            fn (Builder $activityQuery): Builder => $activityQuery->where('territory_id', $owner->getKey()),
                                        );
                                    }
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->required(fn (Get $get): bool => self::isType($get('type'), EventType::Attack)),
                    ]),
                Section::make('Capture')
                    ->visible(fn (Get $get): bool => self::isType($get('type'), EventType::Capture) && $context !== self::ContextTerritory)
                    ->schema([
                        Select::make('target_id')
                            ->label('Territory')
                            ->options(fn (): array => Territory::query()->orderBy('name')->pluck('name', 'id')->all())
                            ->searchable()
                            ->preload()
                            ->required(fn (Get $get): bool => self::isType($get('type'), EventType::Capture))
                            ->rules([
                                fn (Get $get): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                                    if (! self::isType($get('type'), EventType::Capture)) {
                                        return;
                                    }

                                    $territory = Territory::query()->find($value);

                                    if (! $territory instanceof Territory || $territory->current_hitpoints !== 0) {
                                        $fail('Capture requires a territory with 0 hitpoints.');
                                    }
                                },
                            ]),
                    ]),
                Section::make('Points')
                    ->visible(fn (Get $get): bool => $context === self::ContextTeam || self::isType($get('type'), EventType::Points))
                    ->schema([
                        TextInput::make('details.delta')
                            ->label('Delta')
                            ->integer(fn (Get $get): bool => $context === self::ContextTeam || self::isType($get('type'), EventType::Points))
                            ->required(fn (Get $get): bool => $context === self::ContextTeam || self::isType($get('type'), EventType::Points))
                            ->rules([
                                fn (Get $get): Closure => function (string $attribute, mixed $value, Closure $fail) use ($context, $get): void {
                                    if (! ($context === self::ContextTeam || self::isType($get('type'), EventType::Points))) {
                                        return;
                                    }

                                    if (! is_numeric($value) || (int) $value === 0) {
                                        $fail('The delta must be a non-zero integer.');
                                    }
                                },
                            ]),
                        Textarea::make('details.reason')
                            ->label('Reason')
                            ->rows(3)
                            ->required(fn (Get $get): bool => $context === self::ContextTeam || self::isType($get('type'), EventType::Points))
                            ->maxLength(1000),
                    ]),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function mutate(array $data, string $context = self::ContextResource, ?Model $owner = null): array
    {
        if ($context === self::ContextTeam && $owner instanceof Team) {
            return Event::pointsAttributes(
                $owner->getKey(),
                (int) data_get($data, 'details.delta'),
                (string) data_get($data, 'details.reason'),
            );
        }

        if ($context === self::ContextPlayer && $owner instanceof Player) {
            $data['actor_id'] = $owner->getKey();
        }

        $type = self::resolveType($data['type'] ?? null);

        if ($type === EventType::Attack) {
            return Event::attackAttributes((int) $data['actor_id'], (int) $data['task_id']);
        }

        if ($type === EventType::Capture) {
            $territoryId = $context === self::ContextTerritory && $owner instanceof Territory
                ? $owner->getKey()
                : (int) $data['target_id'];

            $territory = Territory::query()->find($territoryId);

            if (! $territory instanceof Territory || $territory->current_hitpoints !== 0) {
                throw ValidationException::withMessages([
                    'target_id' => 'Capture requires a territory with 0 hitpoints.',
                ]);
            }

            return Event::captureAttributes((int) $data['actor_id'], $territoryId);
        }

        return Event::pointsAttributes(
            (int) $data['actor_id'],
            (int) data_get($data, 'details.delta'),
            (string) data_get($data, 'details.reason'),
        );
    }

    public static function isType(mixed $type, EventType $expected): bool
    {
        return self::resolveType($type) === $expected;
    }

    public static function resolveType(mixed $type): ?EventType
    {
        if ($type instanceof EventType) {
            return $type;
        }

        if (is_string($type) && $type !== '') {
            return EventType::tryFrom($type);
        }

        return null;
    }

    /**
     * @return array<string, string>
     */
    private static function typeOptions(string $context): array
    {
        $types = match ($context) {
            self::ContextTeam => [EventType::Points],
            self::ContextTerritory, self::ContextPlayer => [EventType::Attack, EventType::Capture],
            default => EventType::cases(),
        };

        $options = [];

        foreach ($types as $type) {
            $options[$type->value] = $type->getLabel();
        }

        return $options;
    }

    /**
     * @return array<int, string>
     */
    private static function actorOptions(mixed $type): array
    {
        if (self::isType($type, EventType::Points)) {
            return Team::query()->orderBy('name')->pluck('name', 'id')->all();
        }

        return Player::query()
            ->where('type', PlayerType::Contestant)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }
}
