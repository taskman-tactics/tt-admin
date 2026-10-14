<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Enums\DropTable;
use App\Models\Task;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class TaskForm
{
    public static function configure(Schema $schema, bool $includeActivity = true): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Select::make('activity_id')
                    ->label('Activity')
                    ->relationship('activity', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->visible($includeActivity),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->unique(
                        table: Task::class,
                        column: 'name',
                        ignoreRecord: true,
                        modifyRuleUsing: function (Unique $rule, Get $get, TextInput $component) use ($includeActivity): Unique {
                            $activityId = $includeActivity
                                ? $get('activity_id')
                                : $component->getLivewire()->getOwnerRecord()->getKey();

                            return $rule->where(
                                fn ($query) => $query->where('activity_id', $activityId),
                            );
                        },
                    ),
                Select::make('drop_table')
                    ->options(DropTable::class)
                    ->required(),
                TextInput::make('drop_rate')
                    ->numeric()
                    ->step('0.000000001')
                    ->required()
                    ->rules(['numeric', 'gt:0', 'lt:1']),
                TextInput::make('attack_roll')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
