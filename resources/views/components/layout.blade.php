<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Document</title>
</head>

<body>
    <div class="container my-5">
        {{-- {{ $slot }} --}}
    </div>
    <main class="container">
        @auth
            <h3>Welcome {{ Auth::user()->name }}</h3>
        @endauth
        {{ $slot }}
    </main>

    <footer>
        <p class="text-center">Aulab project: Laravel DB</p>
    </footer>

    @vite('resources/js/app.js')
</body>

</html>
