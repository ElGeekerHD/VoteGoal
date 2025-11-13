<?php

namespace Azuriom\Plugin\VoteGoal\Models;

use Azuriom\Models\Server;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class VoteReward extends Model
{
    protected $table = 'votegoal_rewards';

    protected $fillable = [
        'goal_id',
        'threshold',
        'commands',
        'is_completed',
        'completed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function goal()
    {
        return $this->belongsTo(VoteGoal::class, 'goal_id');
    }

    public function trigger()
    {
        if ($this->is_completed) {
            return;
        }

        $commands = explode("\n", $this->commands);
        $servers = Server::executable()->get();

        foreach ($servers as $server) {
            foreach ($commands as $command) {
                $command = trim($command);
                if (empty($command)) {
                    continue;
                }

                try {
                    $server->bridge->executeCommand($command);
                    Log::info("VoteGoal: Commande exécutée - {$command} sur {$server->name}");
                } catch (\Exception $e) {
                    Log::error("VoteGoal: Erreur d'exécution - {$command}: {$e->getMessage()}");
                }
            }
        }

        $this->update([
            'is_completed' => true,
            'completed_at' => now(),
        ]);
    }

    public function getFormattedThreshold()
    {
        return number_format($this->threshold, 0, ',', ' ');
    }
}