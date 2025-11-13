<?php

namespace Azuriom\Plugin\VoteGoal\Models;

use Illuminate\Database\Eloquent\Model;

class VoteGoal extends Model
{
    protected $table = 'votegoal_goals';

    protected $fillable = [
        'title',
        'target_votes',
        'current_votes',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function rewards()
    {
        return $this->hasMany(VoteReward::class, 'goal_id')->orderBy('threshold');
    }

    public function getProgressPercentage()
    {
        if ($this->target_votes == 0) {
            return 0;
        }
        return min(100, ($this->current_votes / $this->target_votes) * 100);
    }

    public function incrementVotes($amount = 1)
    {
        $this->increment('current_votes', $amount);
        $this->checkAndTriggerRewards();
    }

    public function checkAndTriggerRewards()
    {
        $rewards = $this->rewards()
            ->where('is_completed', false)
            ->where('threshold', '<=', $this->current_votes)
            ->get();

        foreach ($rewards as $reward) {
            $reward->trigger();
        }
    }

    public function reset()
    {
        $this->update(['current_votes' => 0]);
        $this->rewards()->update(['is_completed' => false, 'completed_at' => null]);
    }

    public static function getActiveGoal()
    {
        return self::where('is_active', true)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();
    }
}