@extends('layouts.main')

@section('title', 'Створення петиції')

@section('content')
    <form method="post" action="{{ route($petition->exists ? 'petitions.update' : 'petitions.store', [
        'petition' => $petition
    ]) }}">
        {{ csrf_field() }}
        @if($petition->exists)
            {{ method_field('PUT') }}
        @endif

        <fieldset>
            <legend>Створення нової петиції</legend>
            <div class="row mb-3">
                <label for="title" class="col-lg-2 col-form-label">Тема</label>
                <div class="col-lg-10">
                    <input type="text" @class(['form-control', 'is-invalid' => $errors->has('title')]) name="title" id="title" value="{{ old('title', $petition->title) }}">
                    <div class="invalid-feedback">{{ $errors->first('title') }}</div>
                </div>
            </div>
            <div class="row mb-3">
                <label for="content" class="col-lg-2 col-form-label">Зміст</label>
                <div class="col-lg-10">
                    <textarea @class(['form-control', 'is-invalid' => $errors->has('content')]) rows="10" name="content" id="content">{{ old('content', $petition->content) }}</textarea>
                    <div class="invalid-feedback">{{ $errors->first('content') }}</div>
                    <div class="form-text">Опишіть докладно суть запропонованих змін.</div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-lg-10 offset-lg-2">
                    <button type="submit" class="btn btn-success">Зберегти</button>
                </div>
            </div>
        </fieldset>
    </form>
@endsection