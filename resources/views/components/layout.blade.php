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
        <nav class="nav d-flex align-items-center justify-content-between">
            @auth
                <div class="d-flex align-items-center">
                    <a class="nav-link active" aria-current="page" href="/">Home</a>
                    <a class="nav-link" href="{{ route('create') }}">Post</a>
                    <a class="nav-link" href="{{ route('index') }}">All Posts</a>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-outline theme-danger">Logout</button>
                </form>
            @else
                <div class="d-flex align-items-center">
                    <a class="nav-link active" aria-current="page" href="/">Home</a>
                    <a class="nav-link" href="{{ route('index') }}">All Posts</a>
                </div>
                <div class="d-flex align-items-center">
                    <a class="nav-link" href="{{ route('login') }}">Log in</a>
                    <a class="nav-link" href="{{ route('register') }}">Sign in</a>
                @endauth
            </div>
        </nav>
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
