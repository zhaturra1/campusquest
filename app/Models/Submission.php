<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Submission extends Model
{
    protected $fillable = [
        'user_id',
        'mission_id',
        'participation_role',
        'activity_date',
        'proof_file',
        'notes',
        'status',
        'admin_notes',
        'validated_by',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'validated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function proofUrl(): ?string
    {
        if (! $this->proof_file || ! str_starts_with($this->proof_file, 'proofs/')) {
            return null;
        }

        return Storage::disk('public')->url($this->proof_file);
    }
}
