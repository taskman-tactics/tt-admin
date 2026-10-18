<?php

namespace App\Filament\Resources\Dinks\Actions;

use App\Models\Dink;
use Filament\Actions\Action;
use Filament\Infolists\Components\ImageEntry;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;

class PreviewDinkImageAction {
    public static function make(string $name = 'previewImage'): Action {
        return Action::make($name)
            ->label('Preview')
            ->icon(Heroicon::OutlinedArrowsPointingOut)
            ->modalHeading(fn (Dink $record): string => "{$record->player_name} — Image")
            ->modalWidth(Width::ThreeExtraLarge)
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Close')
            ->visible(fn (?Dink $record): bool => filled($record?->image_path))
            ->schema([
                ImageEntry::make('image_path')
                    ->hiddenLabel()
                    ->disk('dink')
                    ->checkFileExistence(false)
                    ->imageHeight('auto')
                    ->imageWidth('100%')
                    ->extraImgAttributes([
                        'class' => 'mx-auto !max-w-full !object-contain',
                        'alt' => 'Dink image preview',
                    ]),
            ]);
    }
}
