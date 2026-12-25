<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mission extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'location',
        'image_path',
        'partner_name',
        'registration_url',
        'xp_reward',
        'deadline',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function resolvedImagePath(): string
    {
        if (! empty($this->image_path)) {
            return $this->image_path;
        }

        return match ($this->category) {
            'Seminar' => '/images/missions/mission-seminar.svg',
            'Lomba' => '/images/missions/mission-hackathon.svg',
            'Sosial' => '/images/missions/mission-baksos.svg',
            'Kepanitiaan' => '/images/missions/mission-pkkmb.svg',
            default => '/images/missions/mission-jurnal.svg',
        };
    }

    public function resolvedPartnerName(): string
    {
        if (! empty($this->partner_name)) {
            return $this->partner_name;
        }

        return match ($this->category) {
            'Seminar' => 'HIMA S1 TI & Cyber Community',
            'Lomba' => 'Tel-U Innovation Hub',
            'Sosial' => 'BEM & Pengmas Telkom University',
            'Kepanitiaan' => 'Panitia Pusat PKKMB Tel-U',
            default => 'Open Library & Riset Tel-U',
        };
    }

    public function isExternalRegistration(): bool
    {
        return ! empty($this->registration_url) && str_starts_with($this->registration_url, 'http');
    }
}
