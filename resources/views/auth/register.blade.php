<x-layout>
    <x-navbar />
    <form class="container my-10 form-custom" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                aria-describedby="emailHelp" value="{{ old('email') }}">
            <div id="emailHelp" class="form-text">We’ll never share your email with anyone else.</div>
            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name') }}">
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3 d-flex align-items-center justify-content-between">
            <div class="password-custom">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password"
                    id="password">
                @error('password')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="password-custom ms-4">
                <label for="password_confirmation" class="form-label">Password Confirmation</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password_confirmation" id="password_confirmation">
                @error('password')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="form-field">
            <input type="checkbox" id="checkbox" name="checkbox" class="check mt-2">
            <div class="form-field-content">
                <label for="checkbox" class="@error('checkbox') is-invalid @enderror">Agree to terms and
                    conditions</label>
            </div>
            @error('checkbox')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn-solid theme-primary align-self-start mt-5" type="submit">Submit</button>
    </form>
</x-layout>
