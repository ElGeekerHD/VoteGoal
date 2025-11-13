<?php
namespace Azuriom\Plugin\VoteGoal\Providers;

use Azuriom\Extensions\Plugin\BasePluginServiceProvider;
use Azuriom\Models\Permission;
use Azuriom\Plugin\VoteGoal\Models\VoteGoal;
use Illuminate\Support\Facades\View;

class VoteGoalServiceProvider extends BasePluginServiceProvider
{
    public function boot()
    {
        $this->loadViews();
        $this->loadTranslations();
        $this->loadMigrations();

        // Enregistrer les permissions
        Permission::registerPermissions([
            'votegoal.admin' => 'votegoal::admin.permissions.admin',
        ]);

        // Enregistrer le menu admin
        $this->registerAdminNavigation();

        // Composeur de vue pour le widget
        View::composer('vote::votes.index', function ($view) {
            $goal = VoteGoal::getActiveGoal();
            $view->with('voteGoal', $goal);
        });

        // Écouter les votes
        if (plugins()->isEnabled('vote')) {
            \Azuriom\Plugin\Vote\Models\Vote::created(function ($vote) {
                $activeGoal = VoteGoal::getActiveGoal();
                if ($activeGoal) {
                    $activeGoal->incrementVotes();
                }
            });
        }
    }

    protected function adminNavigation()
    {
        return [
            'votegoal' => [
                'name' => trans('votegoal::admin.nav.title'),
                'icon' => 'bi bi-trophy',
                'route' => 'votegoal.admin.*',
                'permission' => 'votegoal.admin',
            ],
        ];
    }
}
