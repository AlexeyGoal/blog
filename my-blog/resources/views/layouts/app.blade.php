<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Блог') — {{ config('app.name', 'Блог') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff;
            color: #222;
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.5;
        }

        a {
            color: #0645ad;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .site-header {
            border-bottom: 1px solid #ccc;
            padding: 12px 0;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            color: #000;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
        }

        .header-inner nav {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        main.container {
            padding-top: 24px;
            padding-bottom: 32px;
        }

        h1,
        h2,
        h3 {
            line-height: 1.25;
        }

        h1 {
            font-size: 28px;
        }

        .post-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .card,
        .post-full,
        .form-card,
        .table-wrap,
        .empty-state {
            border: 1px solid #ccc;
            padding: 16px;
        }

        .post-card {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .post-card h2 {
            margin: 0;
            font-size: 20px;
        }

        .post-card p {
            margin: 0;
        }

        .read-more {
            font-weight: bold;
        }

        .meta,
        .muted,
        .hint {
            color: #666;
            font-size: 14px;
        }

        .post-full h1 {
            margin-top: 4px;
        }

        .lead {
            font-size: 16px;
        }

        .post-body {
            border-top: 1px solid #ddd;
            margin-top: 16px;
            padding-top: 16px;
        }

        .comments-section {
            margin-top: 24px;
        }

        .comment {
            border: 1px solid #ddd;
            margin-bottom: 8px;
            padding: 12px;
        }

        .comment-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 4px;
            color: #666;
            font-size: 14px;
        }

        .comment p {
            margin: 0;
        }

        .button,
        .link-button {
            font: inherit;
            cursor: pointer;
        }

        .button {
            display: inline-block;
            border: 1px solid #555;
            background: #f2f2f2;
            color: #000;
            padding: 6px 10px;
            text-decoration: none;
        }

        .button:hover {
            background: #e5e5e5;
        }

        .button-small {
            font-size: 13px;
            padding: 3px 8px;
        }

        .button-secondary,
        .button-outline {
            background: #fff;
        }

        .button-danger {
            border-color: #b00;
            color: #b00;
        }

        .link-button {
            border: 0;
            background: none;
            color: #0645ad;
            padding: 0;
        }

        .inline {
            display: inline;
        }

        .alert {
            border: 1px solid #ccc;
            background: #f7f7f7;
            margin-bottom: 16px;
            padding: 10px 12px;
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .alert-success {
            border-color: #080;
            background: #f3fff3;
            color: #060;
        }

        .alert-error {
            border-color: #b00;
            background: #fff5f5;
            color: #900;
        }

        .badge {
            display: inline-block;
            border: 1px solid #aaa;
            background: #f7f7f7;
            color: #333;
            font-size: 12px;
            padding: 0 5px;
        }

        .admin-nav {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .admin-nav a {
            border: 1px solid #ccc;
            color: #222;
            padding: 4px 8px;
            text-decoration: none;
        }

        .admin-nav a.active {
            background: #eee;
            font-weight: bold;
        }

        .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .page-head h1 {
            margin: 0;
        }

        .table-wrap {
            overflow-x: auto;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            border-bottom: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f5f5f5;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .table-actions,
        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .table-actions form {
            margin: 0;
        }

        .form-card {
            padding: 20px;
        }

        label {
            display: block;
            margin-bottom: 12px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="datetime-local"],
        textarea {
            display: block;
            width: 100%;
            margin-top: 4px;
            border: 1px solid #bbb;
            background: #fff;
            padding: 6px 8px;
            font: inherit;
        }

        textarea {
            resize: vertical;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }

        .hint {
            margin: -6px 0 12px;
        }

        .auth-card {
            max-width: 400px;
            margin: 0 auto;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .checkbox input {
            width: auto;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px;
            font-size: 14px;
        }

        .pagination .pages {
            display: flex;
            gap: 4px;
        }

        .pagination a,
        .pagination .current {
            border: 1px solid #ccc;
            padding: 2px 7px;
            text-decoration: none;
        }

        .pagination .current {
            background: #eee;
            font-weight: bold;
        }

        .empty-state {
            color: #666;
            padding: 24px;
            text-align: center;
        }

        .site-footer {
            border-top: 1px solid #ccc;
            color: #666;
            font-size: 13px;
            padding: 16px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('posts.index') }}" class="brand">Блог</a>

            <nav>
                <a href="{{ route('posts.index') }}">Публикации</a>

                @auth
                    <a href="{{ route('admin.posts.index') }}">Управление</a>

                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.comments.index') }}">
                            Модерация
                            @if ($pendingCommentsCount > 0)
                                <span class="badge">{{ $pendingCommentsCount }}</span>
                            @endif
                        </a>
                    @endif

                    <span class="muted">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="link-button">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Войти</a>
                    <a href="{{ route('register') }}">Регистрация</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">Блог на Laravel {{ Illuminate\Foundation\Application::VERSION }}</div>
    </footer>
</body>
</html>
