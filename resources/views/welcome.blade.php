<x-layout>
    <x-navbar />
    <img class="rounded" src="/storage/media/Gemini_Generated_Image_7rnb357rnb357rnb.jpg" alt="Backgroud image">
    @auth
        <a href="{{ route('create') }}"><button class="btn-solid theme-primary btn-custom">Post anything you
                want</button></a>
    @else
        <a href="{{ route('register') }}"><button class="btn-solid theme-primary btn-custom">Sign in to post
                anything you want</button></a>
    @endauth
</x-layout>
