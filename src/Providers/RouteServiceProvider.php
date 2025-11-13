<?php
namespace Azuriom\Plugin\VoteGoal\Providers;

use Azuriom\Extensions\Plugin\BaseRouteServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends BaseRouteServiceProvider
{
    protected $namespace = 'Azuriom\Plugin\VoteGoal\Controllers';

    public function loadRoutes()
    {
        $this->mapAdminRoutes();
    }

    protected function mapAdminRoutes()
    {
        Route::prefix('admin/votegoal')
            ->middleware(['web', 'auth', 'admin'])
            ->namespace($this->namespace . '\Admin')
            ->name('votegoal.admin.')
            ->group(plugin_path('votegoal/routes/admin.php'));
    }
}
