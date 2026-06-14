<!DOCTYPE html>
<html lang="id">

<head>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body>

    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />

</body>

</html>