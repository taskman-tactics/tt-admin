<?php

namespace App\Enums;

use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasColor;

enum DinkType: string implements HasColor {
    case Clue = 'CLUE';
    case Collection = 'COLLECTION';
    case Death = 'DEATH';
    case Level = 'LEVEL';
    case Loot = 'LOOT';
    case Pet = 'PET';
    case Quest = 'QUEST';
    case Slayer = 'SLAYER';
    case Speedrun = 'SPEEDRUN';
    case KillCount = 'KILL_COUNT';
    case CombatAchievement = 'COMBAT_ACHIEVEMENT';
    case AchievementDiary = 'ACHIEVEMENT_DIARY';
    case BarbarianAssaultGamble = 'BARBARIAN_ASSAULT_GAMBLE';
    case PlayerKill = 'PLAYER_KILL';
    case GroupStorage = 'GROUP_STORAGE';
    case GrandExchange = 'GRAND_EXCHANGE';
    case LeaguesArea = 'LEAGUES_AREA';
    case LeaguesMastery = 'LEAGUES_MASTERY';
    case LeaguesRelic = 'LEAGUES_RELIC';
    case LeaguesTask = 'LEAGUES_TASK';
    case Login = 'LOGIN';
    case Logout = 'LOGOUT';
    case ToaUnique = 'TOA_UNIQUE';
    case Trade = 'TRADE';
    case Chat = 'CHAT';
    case XpMilestone = 'XP_MILESTONE';
    case ExternalPlugin = 'EXTERNAL_PLUGIN';
    case GroupBankContents = 'GROUP_BANK_CONTENTS';

    public function getColor(): array {
        return match ($this) {
            self::Clue => Color::Amber,
            self::Collection => Color::Blue,
            self::Death => Color::Red,
            self::Level => Color::Green,
            self::Loot => Color::Yellow,
            self::Pet => Color::Pink,
            self::Quest => Color::Indigo,
            self::Slayer => Color::Orange,
            self::Speedrun => Color::Cyan,
            self::KillCount => Color::Rose,
            self::CombatAchievement => Color::Emerald,
            self::AchievementDiary => Color::Teal,
            self::BarbarianAssaultGamble => Color::Fuchsia,
            self::PlayerKill => Color::Red,
            self::GroupStorage => Color::Slate,
            self::GrandExchange => Color::Lime,
            self::LeaguesArea => Color::Sky,
            self::LeaguesMastery => Color::Violet,
            self::LeaguesRelic => Color::Purple,
            self::LeaguesTask => Color::Blue,
            self::Login => Color::Green,
            self::Logout => Color::Gray,
            self::ToaUnique => Color::Amber,
            self::Trade => Color::Lime,
            self::Chat => Color::Sky,
            self::XpMilestone => Color::Emerald,
            self::ExternalPlugin => Color::Zinc,
            self::GroupBankContents => Color::Stone,
        };
    }
}
