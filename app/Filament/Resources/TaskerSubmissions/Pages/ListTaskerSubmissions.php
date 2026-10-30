<?php

namespace App\Filament\Resources\TaskerSubmissions\Pages;

use App\Filament\Resources\TaskerSubmissions\TaskerSubmissionResource;
use Filament\Resources\Pages\ListRecords;

class ListTaskerSubmissions extends ListRecords {
    protected static string $resource = TaskerSubmissionResource::class;
}
