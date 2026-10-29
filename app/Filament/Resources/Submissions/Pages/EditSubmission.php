<?php

namespace App\Filament\Resources\Submissions\Pages;

use App\Filament\Resources\Submissions\SubmissionResource;
use Filament\Resources\Pages\EditRecord;

class EditSubmission extends EditRecord {
    protected static string $resource = SubmissionResource::class;
}
