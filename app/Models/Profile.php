<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Profile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'reference_code',
        'user_id',
        'first_name',
        'last_name',
        'date_of_birth',
        'place_of_birth',
        'nationality',
        'passport_number',
        'passport_expires_at',
        'phone',
        'email',
        'city',
        'country',
        'address',
        'data_consent_at',
        'agent_notes',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'passport_expires_at' => 'date',
            'data_consent_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Profile $profile): void {
            if (empty($profile->uuid)) {
                $profile->uuid = (string) Str::uuid();
            }

            if (empty($profile->reference_code)) {
                $year = now()->format('Y');
                $nextNumber = ((int) static::withTrashed()->max('id')) + 1;
                $profile->reference_code = sprintf('MDC-%s-%06d', $year, $nextNumber);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ProfileSection::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function completionScore(): int
    {
        $score = 0;

        if (! empty($this->first_name) && ! empty($this->last_name)) {
            $score += 15;
        }
        if (! empty($this->phone) && ! empty($this->email)) {
            $score += 15;
        }
        if (! empty($this->passport_number)) {
            $score += 15;
        }
        if (! empty($this->nationality) && ! empty($this->city) && ! empty($this->country)) {
            $score += 15;
        }
        if (! is_null($this->data_consent_at)) {
            $score += 10;
        }

        $sectionTypesCount = $this->sections()->distinct('type')->count('type');
        $score += min(30, $sectionTypesCount * 10);

        return min(100, $score);
    }
}
