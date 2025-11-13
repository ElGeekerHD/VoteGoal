@extends('admin.layouts.admin')

@section('title', trans('votegoal::admin.goals.create'))

@section('content')
<div class="card shadow mb-4">
    <div class="card-body">
        <h5 class="card-title">
            {{ trans('votegoal::admin.goals.create') }}
        </h5>

        <form action="{{ route('votegoal.admin.goals.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="titleInput">{{ trans('votegoal::admin.goals.fields.title') }}</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                       id="titleInput" name="title" value="{{ old('title') }}" required>
                @error('title')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="targetVotesInput">{{ trans('votegoal::admin.goals.fields.target_votes') }}</label>
                        <input type="number" class="form-control @error('target_votes') is-invalid @enderror" 
                               id="targetVotesInput" name="target_votes" value="{{ old('target_votes') }}" required min="1">
                        @error('target_votes')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="startDateInput">{{ trans('votegoal::admin.goals.fields.start_date') }}</label>
                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                               id="startDateInput" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" required>
                        @error('start_date')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="endDateInput">{{ trans('votegoal::admin.goals.fields.end_date') }}</label>
                        <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                               id="endDateInput" name="end_date" value="{{ old('end_date', now()->endOfMonth()->format('Y-m-d')) }}" required>
                        @error('end_date')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3 form-check form-switch">
                <input type="checkbox" class="form-check-input" id="isActiveSwitch" 
                       name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <label class="form-check-label" for="isActiveSwitch">
                    {{ trans('votegoal::admin.goals.fields.is_active') }}
                </label>
            </div>

            <hr>

            <h5 class="mb-3">{{ trans('votegoal::admin.goals.rewards.title') }}</h5>
            
            <div id="rewards-container">
                <div class="reward-item card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">{{ trans('votegoal::admin.goals.rewards.threshold') }}</label>
                                    <input type="number" class="form-control" name="rewards[0][threshold]" min="1">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">{{ trans('votegoal::admin.goals.rewards.commands') }}</label>
                                    <textarea class="form-control" name="rewards[0][commands]" rows="3" 
                                              placeholder="say Objectif atteint !&#10;give @a diamond 1"></textarea>
                                    <small class="form-text text-muted">{{ trans('votegoal::admin.goals.rewards.commands_help') }}</small>
                                </div>
                            </div>
                            <div class="col-md-1 d-flex align-items-start justify-content-end">
                                <button type="button" class="btn btn-danger remove-reward" style="display: none;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-secondary mb-3" id="add-reward">
                <i class="bi bi-plus-lg"></i> {{ trans('votegoal::admin.goals.rewards.add') }}
            </button>

            <hr>

            <div class="mb-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> {{ trans('votegoal::admin.actions.save') }}
                </button>
                <a href="{{ route('votegoal.admin.goals.index') }}" class="btn btn-secondary">
                    {{ trans('votegoal::admin.actions.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let rewardIndex = 1;

document.getElementById('add-reward').addEventListener('click', function() {
    const container = document.getElementById('rewards-container');
    const newReward = document.createElement('div');
    newReward.className = 'reward-item card mb-3';
    newReward.innerHTML = `
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">{{ trans('votegoal::admin.goals.rewards.threshold') }}</label>
                        <input type="number" class="form-control" name="rewards[${rewardIndex}][threshold]" min="1">
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">{{ trans('votegoal::admin.goals.rewards.commands') }}</label>
                        <textarea class="form-control" name="rewards[${rewardIndex}][commands]" rows="3" 
                                  placeholder="say Objectif atteint !
give @a diamond 1"></textarea>
                        <small class="form-text text-muted">{{ trans('votegoal::admin.goals.rewards.commands_help') }}</small>
                    </div>
                </div>
                <div class="col-md-1 d-flex align-items-start justify-content-end">
                    <button type="button" class="btn btn-danger remove-reward">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    container.appendChild(newReward);
    rewardIndex++;
    updateRemoveButtons();
});

document.getElementById('rewards-container').addEventListener('click', function(e) {
    if (e.target.closest('.remove-reward')) {
        e.target.closest('.reward-item').remove();
        updateRemoveButtons();
    }
});

function updateRemoveButtons() {
    const rewards = document.querySelectorAll('.reward-item');
    rewards.forEach((reward, index) => {
        const removeBtn = reward.querySelector('.remove-reward');
        if (rewards.length > 1) {
            removeBtn.style.display = 'block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}
</script>
@endpush