<?php

namespace Azuriom\Plugin\VoteGoal\View\Composers;

use Azuriom\Plugin\VoteGoal\Models\VoteGoal;
use Illuminate\View\View;

class VoteGoalComposer
{
    public function compose(View $view)
    {
        $goal = VoteGoal::getActiveGoal();
        
        $view->with('voteGoal', $goal);
    }
}