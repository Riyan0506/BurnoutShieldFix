<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    // ─── Filament access ───────────────────────────────────
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }

    // ─── Relations ─────────────────────────────────────────
    public function demographic(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(DemographicData::class);
    }

    public function assessments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Assessment::class)->latest();
    }

    public function predictions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PredictionResult::class)->latest();
    }

    public function calendarToken(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CalendarToken::class);
    }

    public function calendarEvents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CalendarEvent::class);
    }

    // ─── Helpers ───────────────────────────────────────────
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function recommendations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Recommendation::class);
    }

    public function latestPrediction(): ?PredictionResult
    {
        return $this->predictions()->first();
    }

    public function hasCalendarConnected(): bool
    {
        $token = $this->calendarToken;
        return $token && $token->access_token;
    }

    /**
     * Determine if the user has verified their email address.
     * Mirrors the behavior of MustVerifyEmail so we can use it explicitly in auth flows.
     */
    public function hasVerifiedEmail(): bool
    {
        return ! is_null($this->email_verified_at);
    }

    /**
     * Mark the given user's email as verified.
     */
    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();
    }
}
