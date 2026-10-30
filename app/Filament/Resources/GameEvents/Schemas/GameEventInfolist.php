<?php

namespace App\Filament\Resources\GameEvents\Schemas;

use Filament\Infolists\Components\CodeEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Phiki\Grammar\Grammar;

class GameEventInfolist {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(1)
            ->components([
                TextEntry::make('event'),
                TextEntry::make('created_at')
                    ->dateTime(),
                CodeEntry::make('payload')
                    ->grammar(Grammar::Json)
                    ->copyable()
                    ->columnSpanFull(),
            ]);
    }
}
