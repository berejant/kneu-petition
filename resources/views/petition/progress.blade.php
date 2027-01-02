<div class="petition-votes">
    <div class="petition-votes__title">Голосів</div>
    <div class="petition-votes__count">
        <span class="petition-votes__count-current">{{ $petition->votes }}</span>
        / <span class="petition-votes__count-max">{{ config('petition.votes_count_for_success') }}</span>
        (<span class="petition-votes__progress-value">{{ $petition->getProgress() }}%</span>)
    </div>
    <div class="petition-votes__progress progress">
        <div class="petition-votes__progress-bar progress-bar bg-success" style="width: {{ $petition->getProgress() }}%"></div>
    </div>
</div>

<div @class([
    'petition-resolution',
    'text-warning' => $petition->getResolution() === 'open',
    'text-primary' => $petition->getResolution() === 'successful',
    'text-danger' => $petition->getResolution() === 'closed',
])>
    <i class="icon icon-resolution-{{ $petition->getResolution() }}"></i>
    @lang('petition.resolution.' . $petition->getResolution())
</div>

@if(!$petition->is_closed)
    @if (Auth::check() && $petition->hasUserVoted(Auth::id()))
        <button class="vote-button btn btn-success" data-petition-id="{{ $petition->id }}" disabled>
            @lang('petition.alreadyVoted')
        </button>

    @else
        <button class="vote-button btn btn-success require-authentication" data-petition-id="{{ $petition->id }}">
            @lang('petition.vote')
        </button>

    @endif
@endif