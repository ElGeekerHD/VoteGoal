@extends('admin.layouts.admin')

@section('title', trans('votegoal::admin.goals.title'))

@section('content')
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="card-title mb-0">
                {{ trans('votegoal::admin.goals.title') }}
            </h5>
            <a href="{{ route('votegoal.admin.goals.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> {{ trans('votegoal::admin.goals.create') }}
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">{{ trans('votegoal::admin.goals.fields.title') }}</th>
                        <th scope="col">{{ trans('votegoal::admin.goals.fields.progress') }}</th>
                        <th scope="col">{{ trans('votegoal::admin.goals.fields.period') }}</th>
                        <th scope="col">{{ trans('votegoal::admin.goals.fields.status') }}</th>
                        <th scope="col">{{ trans('messages.actions.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($goals as $goal)
                    <tr>
                        <td>{{ $goal->title }}</td>
                        <td>
                            <div class="progress" style="height: 25px; min-width: 200px;">
                                <div class="progress-bar bg-primary" 
                                     role="progressbar" 
                                     style="width: {{ $goal->getProgressPercentage() }}%" 
                                     aria-valuenow="{{ $goal->current_votes }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="{{ $goal->target_votes }}">
                                    {{ number_format($goal->current_votes) }} / {{ number_format($goal->target_votes) }}
                                </div>
                            </div>
                            <small class="text-muted">{{ number_format($goal->getProgressPercentage(), 1) }}%</small>
                        </td>
                        <td>
                            <small>
                                {{ format_date($goal->start_date) }}<br>
                                {{ format_date($goal->end_date) }}
                            </small>
                        </td>
                        <td>
                            @if($goal->is_active)
                                <span class="badge bg-success">{{ trans('votegoal::admin.goals.fields.active') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ trans('votegoal::admin.goals.fields.inactive') }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('votegoal.admin.goals.edit', $goal) }}" 
                               class="btn btn-sm btn-primary" 
                               title="{{ trans('messages.actions.edit') }}">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('votegoal.admin.goals.reset', $goal) }}" 
                                  method="POST" 
                                  class="d-inline">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-sm btn-warning" 
                                        title="{{ trans('messages.actions.reset') }}"
                                        onclick="return confirm('{{ trans('votegoal::admin.goals.confirm.reset') }}')">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </form>

                            <form action="{{ route('votegoal.admin.goals.destroy', $goal) }}" 
                                  method="POST" 
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-sm btn-danger" 
                                        title="{{ trans('messages.actions.delete') }}"
                                        onclick="return confirm('{{ trans('votegoal::admin.goals.confirm.delete') }}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            {{ trans('votegoal::admin.goals.empty') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $goals->links() }}
    </div>
</div>
@endsection