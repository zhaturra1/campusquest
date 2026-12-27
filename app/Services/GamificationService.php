<?php
namespace App\Services;

use App\Models\{Badge, Mission, User, XpHistory};
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public function award(User $user, Mission $mission, string $sourceType, int $sourceId, string $scope = 'kampus', string $rank = 'peserta'): int
    {
        $amount = (int) round($mission->xp_reward
            * config("gamification.scopes.$scope", 1)
            * config("gamification.ranks.$rank", 1));

        return DB::transaction(function () use ($user, $mission, $sourceType, $sourceId, $amount) {
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $key = ['user_id' => $locked->id, 'source_type' => $sourceType, 'source_id' => $sourceId];

            if (XpHistory::where($key)->exists()) {
                return 0; // sudah pernah diberi XP
            }
            XpHistory::create($key + ['description' => $mission->title, 'amount' => $amount]);

            $xp = $locked->xp + $amount;
            $level = collect(config('gamification.levels'))->filter(fn ($min) => $xp >= $min)->keys()->max();
            $locked->update(['xp' => $xp, 'level' => $level]);
            $this->syncBadges($locked);
            $user->refresh();

            return $amount;
        });
    }

    public function syncBadges(User $user): void
    {
        $new = Badge::where('min_xp', '<=', $user->xp)
            ->whereNotIn('id', $user->badges()->pluck('badges.id'))
            ->pluck('id');

        $user->badges()->attach($new, ['awarded_at' => now()]);
    }
}