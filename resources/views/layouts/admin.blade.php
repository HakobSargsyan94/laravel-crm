<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CRM Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <h1>CRM Admin</h1>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="btn" type="submit">Log out</button>
        </form>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
