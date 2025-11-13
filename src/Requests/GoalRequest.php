<?php

namespace Azuriom\Plugin\VoteGoal\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GoalRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'target_votes' => ['required', 'integer', 'min:1'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_active' => ['boolean'],
            'rewards' => ['array'],
            'rewards.*.threshold' => ['nullable', 'integer', 'min:1'],
            'rewards.*.commands' => ['nullable', 'string'],
        ];
    }

    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);
        
        if (!isset($data['is_active'])) {
            $data['is_active'] = false;
        }

        return $data;
    }
}