<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow,noarchive" />

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite([
    'resources/css/app.css',
    'resources/js/app.js'
    ])
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">

            @auth
            <a class="navbar-brand" href="{{ route('file-shares.index') }}">
                髙橋興業 ファイル共有
            </a>
            @else
            <span class="navbar-brand">
                髙橋興業 ファイル共有
            </span>
            @endauth

            @auth

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div
                class="collapse navbar-collapse"
                id="navbarNav">

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a
                            href="{{ route('file-shares.index') }}"
                            class="nav-link">
                            一覧
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            href="{{ route('file-shares.create') }}"
                            class="nav-link">
                            新規登録
                        </a>
                    </li>

                </ul>

                <ul class="navbar-nav">

                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle text-white"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            {{ auth()->user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <a
                                    class="dropdown-item"
                                    href="{{ route('password.edit') }}">
                                    パスワード変更
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>

                                <form
                                    action="{{ route('logout') }}"
                                    method="POST">
                                    @csrf

                                    <button
                                        type="submit"
                                        class="dropdown-item">
                                        ログアウト
                                    </button>

                                </form>

                            </li>

                        </ul>

                    </li>

                </ul>

            </div>

            @endauth

        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>

</body>

</html>