<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Groups App')</title>
</head>
<body>
    <div style="max-width: 900px; margin: 20px auto; font-family: Arial, sans-serif;">
        <h1 style="margin-bottom: 10px;">@yield('header', 'Учебные группы')</h1>
        <hr>
        @if ($errors->any())
            <div style="padding:10px; background:#ffecec; border:1px solid #ffb3b3; margin: 10px 0;">
                <strong>Ошибки:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
