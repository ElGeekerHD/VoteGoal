<?php

namespace Azuriom\Plugin\VoteGoal\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Plugin\VoteGoal\Models\VoteGoal;
use Azuriom\Plugin\VoteGoal\Models\VoteReward;
use Azuriom\Plugin\VoteGoal\Requests\GoalRequest;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function index()
    {
        $goals = VoteGoal::with('rewards')->latest()->paginate(15);
        
        return view('votegoal::admin.goals.index', compact('goals'));
    }

    public function create()
    {
        return view('votegoal::admin.goals.create');
    }

    public function store(GoalRequest $request)
    {
        $goal = VoteGoal::create($request->validated());

        if ($request->has('rewards')) {
            foreach ($request->input('rewards') as $rewardData) {
                if (!empty($rewardData['threshold']) && !empty($rewardData['commands'])) {
                    VoteReward::create([
                        'goal_id' => $goal->id,
                        'threshold' => $rewardData['threshold'],
                        'commands' => $rewardData['commands'],
                    ]);
                }
            }
        }

        return redirect()->route('votegoal.admin.index')
            ->with('success', trans('votegoal::admin.goals.created'));
    }

    public function edit(VoteGoal $goal)
    {
        $goal->load('rewards');
        
        return view('votegoal::admin.goals.edit', compact('goal'));
    }

    public function update(GoalRequest $request, VoteGoal $goal)
    {
        $goal->update($request->validated());

        $goal->rewards()->delete();

        if ($request->has('rewards')) {
            foreach ($request->input('rewards') as $rewardData) {
                if (!empty($rewardData['threshold']) && !empty($rewardData['commands'])) {
                    VoteReward::create([
                        'goal_id' => $goal->id,
                        'threshold' => $rewardData['threshold'],
                        'commands' => $rewardData['commands'],
                    ]);
                }
            }
        }

        return redirect()->route('votegoal.admin.index')
            ->with('success', trans('votegoal::admin.goals.updated'));
    }

    public function destroy(VoteGoal $goal)
    {
        $goal->delete();

        return redirect()->route('votegoal.admin.index')
            ->with('success', trans('votegoal::admin.goals.deleted'));
    }

    public function reset(VoteGoal $goal)
    {
        $goal->reset();

        return redirect()->route('votegoal.admin.index')
            ->with('success', trans('votegoal::admin.goals.reset'));
    }
}