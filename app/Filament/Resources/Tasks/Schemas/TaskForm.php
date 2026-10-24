<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Enums\DropTable;
use App\Enums\TaskStrategy;
use App\Filament\Forms\Components\FractionInput;
use App\Models\Task;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Number;
use Illuminate\Validation\Rules\Unique;

class TaskForm {
    public static function configure(Schema $schema, bool $includeActivity = true): Schema {
        return $schema
            ->columns(2)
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
                FractionInput::make('drop_rate')
                    ->label('Drop rate')
                    ->numeratorAttribute('drop_rate_numerator')
                    ->denominatorAttribute('drop_rate_denominator')
                    ->required()
                    ->live(onBlur: true)
                    ->helperText(function (Get $get): ?string {
                        $numerator = $get('drop_rate.numerator');
                        $denominator = $get('drop_rate.denominator');

                        if (! is_numeric($numerator) || ! is_numeric($denominator) || (float) $denominator <= 0) {
                            return null;
                        }

                        return Number::percentage(
                            ((int) $numerator / (float) $denominator) * 100,
                            maxPrecision: 3,
                        );
                    }),
                TextInput::make('attack_roll')
                    ->required()
                    ->maxLength(255),
                Select::make('strategy')
                    ->options(TaskStrategy::class)
                    ->required()
                    ->default(TaskStrategy::Regular),
                Textarea::make('notes')
                    ->rows(3)
                    ->nullable()
                    ->columnSpanFull()
                    ->helperText('Important additional information about this task.'),
            ]);
    }
}
