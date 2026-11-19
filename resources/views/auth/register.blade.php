<x-layout>
    <form class="container my-10 form-custom" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">We’ll never share your email with anyone else.</div>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" name="name">
        </div>
        <div class="mb-3 d-flex align-items-center justify-content-between">
            <div class="password-custom">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password">
            </div>
            <div class="password-custom ms-4">
                <label for="password_confirmation" class="form-label">Password Confirmation</label>
                <input type="password" class="form-control" name="password_confirmation" id="password_confirmation">
            </div>
        </div>
        <div class="mb-3 form-field">
            <input type="checkbox" id="checkbox" name="checkbox" class="check">
            <label for="checkbox">Check me out</label>
        </div>
        <button type="submit" class="btn-solid theme-primary">Submit</button>
    </form>
</x-layout>
