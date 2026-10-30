<?php

namespace App\Models;

use Database\Factories\AdminFactory;
use Filament\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class Admin extends Authenticatable implements FilamentUser, HasAvatar {
    /** @use HasFactory<AdminFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Submission, $this>
     */
    public function approvedSubmissions(): HasMany {
        return $this->hasMany(Submission::class, 'approved_by');
    }

    /**
     * @return HasMany<TaskerSubmission, $this>
     */
    public function approvedTaskerSubmissions(): HasMany {
        return $this->hasMany(TaskerSubmission::class, 'approved_by');
    }

    public function initials(): string {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    public function getFilamentAvatarUrl(): ?string {
        return $this->avatar_url;
    }

    public function canAccessPanel(Panel $panel): bool {
        return true;
    }

    public function sendPasswordResetNotification($token): void {
        $notification = app(ResetPasswordNotification::class, ['token' => $token]);
        $notification->url = Filament::getResetPasswordUrl($token, $this);

        $this->notify($notification);
    }
}
