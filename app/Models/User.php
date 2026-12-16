<?php

namespace App\Models;

use App\Concerns\HasTeams;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, HasRoles, HasTeams, Notifiable, TwoFactorAuthenticatable {
        HasTeams::teams insteadof HasRoles;
        HasRoles::teams as permissionTeams;
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'current_team_id',
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (User $user): void {
            if (! $user->hasAnyRole(['client', 'admin', 'agent'])) {
                $user->assignRole('client');
            }

            if (class_exists(Team::class) && empty($user->current_team_id)) {
                $team = Team::query()->where('name', 'like', '%MD Consulting%')->first()
                    ?? Team::query()->first();

                if ($team) {
                    if (method_exists($user, 'teams')) {
                        $user->teams()->syncWithoutDetaching([$team->id => ['role' => 'member']]);
                    }
                    $user->forceFill(['current_team_id' => $team->id])->saveQuietly();
                }
            }
        });
    }

    public function currentTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'current_team_id');
    }

    public function personalTeam(): ?Team
    {
        if (! class_exists(Team::class)) {
            return null;
        }

        if (method_exists($this, 'teams')) {
            $personalTeam = $this->teams()
                ->where('teams.is_personal', true)
                ->first();

            if ($personalTeam) {
                return $personalTeam;
            }
        }

        if (method_exists($this, 'ownedTeams')) {
            $ownedPersonalTeam = $this->ownedTeams()
                ->where('teams.is_personal', true)
                ->first();

            if ($ownedPersonalTeam) {
                return $ownedPersonalTeam;
            }
        }

        return null;
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function verifiedSections(): HasMany
    {
        return $this->hasMany(ProfileSection::class, 'verified_by');
    }

    public function isStaff(): bool
    {
        return $this->hasAnyRole(['admin', 'agent']);
    }

    public function initials(): string
    {
        $source = trim((string) ($this->name ?: $this->email ?: 'MD'));
        $parts = preg_split('/\s+/u', $source, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) >= 2) {
            return mb_strtoupper(
                mb_substr($parts[0], 0, 1).mb_substr($parts[count($parts) - 1], 0, 1)
            );
        }

        return mb_strtoupper(mb_substr($source, 0, 2));
    }
}
