<nav class="nav d-flex align-items-center justify-content-between my-5">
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
