@extends('layouts.main')

@section('title', 'Петиція №' . $petition->id . ' - ' . $petition->title)

@section('content')

    <div class="petition-item row">
        <div class="petition-item__header col-12">
            <h3>{{ $petition->title }}</h3>
        </div>

        <div class="petition-item__content col-12 col-sm-8">
            {!! nl2br(e($petition->content)) !!}
        </div>

        <div class="petition-item__progress col-12 col-sm-4 text-center">
            @include('petition.progress')
        </div>


        <div class="petition-item__bottom col-12">
            <div class="row">
                <span class="petition-item__author col-6 col-sm-3">
                    Автор:
                   {{ $petition->user->getName() }}
                </span>

                <span class="petition-item__datetime col-6 col-sm-3 text-muted">
                    {{ $petition->created_at->format('d.m.Y H:i') }}
                </span>

                @can('update', $petition)
                    <div class="petition-item__actions col-12 col-sm-6">
                        <a class="petition-item__edit btn btn-sm btn-warning" href="{{ route('petitions.edit', ['petition' => $petition]) }}">
                            <i class="icon icon-edit"></i> Редагувати
                        </a>

                        @can('delete', $petition)
                        <button class="petition-item__remove btn btn-sm btn-danger" data-petition-id="{{ $petition->id }}"
                                data-confirm-text="Ви дійсно бажаєте видалити цю петицію?">
                            <i class="icon icon-remove"></i> Видалити
                        </button>
                        @endcan

                    </div>
                @endcan
            </div>
        </div>
    </div>

    <div class="petition-comments-list">

        <div class="petition-comments-list__header row">

            <div class="petition-comments-list__header-title h5 col-4">
                Коментарі
            </div>

            <div class="petition-comments-list__actions col-8">
                @if(!$petition->is_closed)
                <div class="petition-comments-list__add-button btn btn-light require-authentication">
                    Додати коментар
                </div>
                @endif
            </div>
        </div>

        <form class="add-comment-form" method="post" data-petition-id="{{ $petition->id }}">
            <fieldset>
                <legend class="add-comment-form__legend">Додати коментар</legend>
                <legend class="edit-comment-form__legend">Редагувати коментар</legend>
                <div class="mb-3">
                    <textarea class="form-control" rows="5" name="content" id="content" required minlength="5" placeholder="Ваш коментар"></textarea>
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Зберегти</button>
                </div>
            </fieldset>
        </form>

        @forelse($petition->petitionComments as $petitionComment)
        <div class="petition-comment-item card mb-4">
            <div class="petition-comment-item__header card-header">
                <span class="petition-comment-item__author">
                    {{ $petitionComment->user->getName() }}
                </span>

                <span class="petition-comment-item__datetime text-muted">
                    {{ $petitionComment->created_at->diffForHumans() }}
                </span>

                @can('update', $petitionComment)
                <span class="petition-comment-item__actions float-end">
                    <button type="button" class="petition-comment-item__edit btn btn-sm btn-warning"
                            data-petition-id="{{ $petition->id }}" data-petition-comment-id="{{ $petitionComment->id }}"
                    >
                        <i class="icon icon-edit"></i> Редагувати
                    </button>

                    @can('delete', $petitionComment)
                    <button type="button" class="petition-comment-item__remove btn btn-sm btn-danger"
                            data-petition-id="{{ $petition->id }}" data-petition-comment-id="{{ $petitionComment->id }}"
                            data-confirm-text="Ви дійсно бажаєте видалити цей коментар?"
                    >
                        <i class="icon icon-remove"></i> Видалити
                    </button>
                    @endcan
                </span>
                @endcan
            </div>

            <div class="petition-comment-item__content card-body">
                {!! nl2br(e($petitionComment->content)) !!}
            </div>
        </div>
        @empty
            <div class="petition-comments-list__empty">
                Коментарі відсутні
            </div>
        @endforelse

    </div>

@endsection