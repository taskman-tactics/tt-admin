<?php

namespace Database\Seeders\OsrsData;

use App\Enums\DropTable;
use App\Enums\TaskStrategy;
use Illuminate\Support\Facades\File;
use RuntimeException;

/**
 * OSRS region/territory/activity/task catalogue for local seeding.
 *
 * Sourced from tt-tooling territory definitions (rates, dice, activities),
 * grouped into wiki-aligned regions (Morytania, Misthalin, Asgarnia,
 * Kharidian Desert, Wilderness). Spreadsheet plan was used as a cross-check.
 *
 * @phpstan-type TaskSeed array{
 *     drop_rate_numerator: int,
 *     drop_rate_denominator: float|int,
 *     attack_roll: string,
 *     drop_table: string,
 *     strategy: string
 * }
 * @phpstan-type ActivitySeed array{kph: float|int, tasks: array<string, TaskSeed>}
 * @phpstan-type TerritorySeed array{
 *     base_hitpoints: int,
 *     max_hitpoints: int,
 *     activities: array<string, ActivitySeed>
 * }
 * @phpstan-type RegionSeed array{territories: array<string, TerritorySeed>}
 */
final class OsrsContent {
    /**
     * @return array<string, RegionSeed>
     */
    public static function catalogue(): array {
        $path = database_path('seeders/OsrsData/osrs-content.json');

        if (! File::exists($path)) {
            throw new RuntimeException("Missing OSRS seed data at [{$path}].");
        }

        /** @var array<string, RegionSeed> $catalogue */
        $catalogue = json_decode(File::get($path), associative: true, flags: JSON_THROW_ON_ERROR);

        return $catalogue;
    }

    /**
     * @return list<string>
     */
    public static function regionNames(): array {
        return array_keys(self::catalogue());
    }

    public static function dropTable(string $value): DropTable {
        return DropTable::from($value);
    }

    public static function strategy(string $value): TaskStrategy {
        return TaskStrategy::from($value);
    }
}
