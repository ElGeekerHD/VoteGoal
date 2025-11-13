@if($voteGoal)
<div class="card mb-4 shadow-sm" style="border-radius: 15px; overflow: hidden;">
    <div class="card-body" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="text-white">
            <h5 class="card-title mb-3">
                <i class="bi bi-trophy-fill"></i> {{ $voteGoal->title }}
            </h5>
            
            <div class="position-relative mb-2">
                <div class="progress" style="height: 40px; background-color: rgba(255,255,255,0.2); border-radius: 20px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                         role="progressbar" 
                         style="width: {{ $voteGoal->getProgressPercentage() }}%; 
                                background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
                                border-radius: 20px;
                                font-size: 16px;
                                font-weight: bold;"
                         aria-valuenow="{{ $voteGoal->current_votes }}" 
                         aria-valuemin="0" 
                         aria-valuemax="{{ $voteGoal->target_votes }}">
                        {{ number_format($voteGoal->current_votes, 0, ',', ' ') }} / {{ number_format($voteGoal->target_votes, 0, ',', ' ') }} votes
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small>
                    <i class="bi bi-calendar3"></i> 
                    Jusqu'au {{ format_date($voteGoal->end_date) }}
                </small>
                <span class="badge bg-light text-dark" style="font-size: 14px; padding: 8px 15px;">
                    {{ number_format($voteGoal->getProgressPercentage(), 1) }}% complété
                </span>
            </div>

            @if($voteGoal->rewards->count() > 0)
            <hr style="border-color: rgba(255,255,255,0.3);">
            <div class="mt-3">
                <h6 class="mb-2"><i class="bi bi-gift-fill"></i> Récompenses à venir :</h6>
                <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                    @foreach($voteGoal->rewards->sortBy('threshold') as $reward)
                        @if(!$reward->is_completed)
                        <div class="badge {{ $voteGoal->current_votes >= $reward->threshold ? 'bg-success' : 'bg-light text-dark' }}" 
                             style="font-size: 13px; padding: 8px 12px; opacity: {{ $voteGoal->current_votes >= $reward->threshold ? '1' : '0.7' }};">
                            @if($voteGoal->current_votes >= $reward->threshold)
                                <i class="bi bi-check-lg"></i>
                            @else
                                <i class="bi bi-lock-fill"></i>
                            @endif
                            {{ number_format($reward->threshold, 0, ',', ' ') }} votes
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endif