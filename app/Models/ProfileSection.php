<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProfileSection extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPES = [
        'education' => 'Formation / Diplôme',
        'experience' => 'Expérience professionnelle',
        'language' => 'Compétence linguistique',
        'project' => 'Projet / Mobilité',
    ];

    public const STATUSES = [
        'pending' => 'En attente',
        'verified' => 'Vérifié',
        'rejected' => 'À corriger',
    ];

    protected $fillable = [
        'profile_id',
        'type',
        'title',
        'subtitle',
        'start_date',
        'end_date',
        'is_current',
        'payload',
        'sort_order',
        'status',
        'rejection_reason',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'payload' => 'array',
            'sort_order' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
