@extends('layouts.main')

@section('title', 'Перелік петиції')

@section('content')

    <div class="petition-qrcode">
        @include('qrcode')
    </div>

    <div class="petition-statistics">
        <div class="petition-statistics__status-diargam"
             data-data='{!! json_encode($statusStatistics, JSON_UNESCAPED_UNICODE) !!}'
             data-title="Розподіл петицій за статусом"
        ></div>
    </div>

    <h1>@lang('petition.filterHeader.' . $filter)</h1>

    <div class="petition-list">
        @foreach($petitions as $petition)
            <div class="petition-list-item">
                <div class="petition-list-item__header row">
                    <a class="petition-list-item__id col-12 col-sm-2" href="{{ route('petitions.show', ['petition' => $petition]) }}">
                        Петиція #{{ $petition->id }}
                    </a>

                    <div class="petition-list-item__title col-12 col-sm-10">
                        Тема: {{ $petition->title }}
                    </div>
                </div>

                <div class="row">
                    <div class="petition-list-item__description col-12 col-sm-8">
                        <div class="petition-list-item__content">
                            {!! nl2br(e($petition->content)) !!}
                        </div>

                        <div class="petition-list-item__description-bottom">
                            {{ $petition->user->first_name }} {{ $petition->user->last_name }}
                            {{ $petition->updated_at->diffForHumans() }}
                        </div>
                    </div>

                    <div class="petition-list-item__progress col-12 col-sm-4 text-center">
                        @include('petition.progress')
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{ $petitions->links() }}

@stop