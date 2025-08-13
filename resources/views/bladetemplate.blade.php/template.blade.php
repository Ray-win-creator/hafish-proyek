<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'restoran lsrsvel')</title>
    @vite(['resources/js/app.css'])
</head>
<body>
    <x-navbar/>
    <main class=min-h-screen p-4>
        {{ $slot }}
    </main>
    <x-footer/>
</body>
</html>