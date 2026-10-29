<?php

namespace App\Filament\Resources\Territories\Export;

use App\Enums\TaskStrategy;
use App\Models\Activity;
use App\Models\Task;
use App\Models\Territory;
use Illuminate\Support\Str;

final class TerritoryMtsExporter {
    public static function filename(Territory $territory): string {
        return "{$territory->slug}.mts";
    }

    public static function toMts(Territory $territory): string {
        $territory->loadMissing('activities.tasks');

        $lines = [
            "import type { Territory } from '@t/_all.mjs';",
            '',
            'export default {',
            "\tname: ".self::quote($territory->name).',',
            "\tbaseDefence: {$territory->base_hitpoints},",
            "\tmaxDefence: {$territory->max_hitpoints},",
            "\tactivities: {",
        ];

        $activities = $territory->activities->values();

        foreach ($activities as $activityIndex => $activity) {
            $isLastActivity = $activityIndex === $activities->count() - 1;
            array_push($lines, ...self::activityLines($activity, $isLastActivity));
        }

        $lines[] = "\t},";
        $lines[] = '} as Territory satisfies Territory;';
        $lines[] = '';

        return implode("\n", $lines);
    }

    /**
     * @return list<string>
     */
    private static function activityLines(Activity $activity, bool $isLast): array {
        $key = self::objectKey($activity->name);
        $lines = [
            "\t\t{$key}: {",
            "\t\t\tkph: ".self::formatNumber($activity->kph).',',
            "\t\t\ttasks: {",
        ];

        $tasks = $activity->tasks->values();

        foreach ($tasks as $taskIndex => $task) {
            $isLastTask = $taskIndex === $tasks->count() - 1;
            array_push($lines, ...self::taskLines($task, $isLastTask));
        }

        $lines[] = "\t\t\t},";
        $lines[] = "\t\t}".($isLast ? '' : ',');

        return $lines;
    }

    /**
     * @return list<string>
     */
    private static function taskLines(Task $task, bool $isLast): array {
        $key = self::objectKey($task->name);
        $indent = "\t\t\t\t";
        $propIndent = "\t\t\t\t\t";
        $lines = [
            "{$indent}{$key}: {",
        ];

        if ($task->strategy === TaskStrategy::MachineGun) {
            $lines[] = "{$propIndent}strategy: 'machine-gun',";
        }

        $lines[] = "{$propIndent}dropRate: ".self::dropRateExpression($task).',';
        $lines[] = "{$propIndent}attacks: [".self::quote((string) $task->attack_roll).'],';
        $lines[] = "{$propIndent}table: ".self::quote($task->drop_table->value).',';
        $lines[] = "{$indent}}".($isLast ? '' : ',');

        return $lines;
    }

    private static function dropRateExpression(Task $task): string {
        $numerator = (int) $task->drop_rate_numerator;
        $denominator = self::formatNumber($task->drop_rate_denominator);

        return "{$numerator} / {$denominator}";
    }

    private static function formatNumber(float|int|string $value): string {
        $number = (float) $value;

        if (floor($number) === $number) {
            return (string) (int) $number;
        }

        $formatted = rtrim(rtrim(sprintf('%.10F', $number), '0'), '.');

        return $formatted === '' ? '0' : $formatted;
    }

    private static function objectKey(string $name): string {
        $key = Str::camel($name);

        if (preg_match('/^[A-Za-z_$][A-Za-z0-9_$]*$/', $key) === 1) {
            return $key;
        }

        return self::quote($key);
    }

    private static function quote(string $value): string {
        return "'".str_replace(['\\', "'"], ['\\\\', "\\'"], $value)."'";
    }
}
