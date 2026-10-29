<?php

namespace App\Filament\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class AncestorBreadcrumbs {
    /**
     * @param  list<array{0: string, 1: class-string<\Filament\Resources\Resource>}>  $ancestors
     * @return array<string, string>
     */
    public static function make(Model $record, array $ancestors): array {
        $record->loadMissing(Arr::pluck($ancestors, 0));

        $breadcrumbs = [];

        foreach ($ancestors as [$relationPath, $resource]) {
            $ancestor = data_get($record, $relationPath);

            if (! $ancestor instanceof Model) {
                continue;
            }

            $breadcrumbs[$resource::getUrl('edit', ['record' => $ancestor])] = (string) $resource::getRecordTitle($ancestor);
        }

        return $breadcrumbs;
    }
}
