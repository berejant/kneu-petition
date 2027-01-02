<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    @vite(['resources/less/app.less', 'resources/js/app.js'])
</head>
<body>

<nav class="main-navbar navbar navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">Петиції КНЕУ</a>

        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#main-navbar-collapse"
                aria-controls="main-navbar-collapse" aria-expanded="false" aria-label="Переключити навігацію">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="main-navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('petitions.index.open')]) href="{{ route('petitions.index.open') }}">@lang('petition.filter.open')</a>
                </li>

                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('petitions.index.successful')]) href="{{ route('petitions.index.successful') }}">@lang('petition.filter.successful')</a>
                </li>

                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('petitions.index')]) href="{{ route('petitions.index') }}">@lang('petition.filter.all')</a>
                </li>

                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('petitions.create')]) href="{{ route('petitions.create') }}">
                        <span class="new-petition-button btn btn-sm btn-light">Подати петицію</span>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav">
                @if(Auth::check())
                    <li class="nav-item">
                        <span class="nav-link"><i class="icon icon-user"></i> Раді бачити, {{ session('userName', 'шановний пане') }}!</span>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="logout-button nav-link"><i class="icon icon-logout"></i> Вийти</a>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link"><i class="icon icon-login"></i> Увійти</a>
                    </li>
                @endif
            </ul>
        </div><!-- /.navbar-collapse -->
    </div><!-- /.container-fluid -->
</nav>


<div class="container" id="app">

    <div class="clearfix"></div>
    @yield('content')

    <footer class="text-center">
        Навчальний проект © 2016 КНЕУ
        <div id="developer">Розробка: Володимир Гужва, Антон Бережний</div>
    </footer>
</div>

    <form id="logout-form" class="d-none" action="{{ url('/logout') }}" method="POST">{{ csrf_field() }}</form>
</body>
</html>
