@extends('auth.layouts.app')

@section('main-content')
<div class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5">

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">

                

                <h4 class="text-center fw-bold mb-4">Create New Account</h4>

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf

                    <!-- Name -->
                    <div class="form-group mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Enter your full name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Enter your email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Enter password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Confirm password">
                    </div>

                    <!-- Submit -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success rounded-pill">
                            Sign Up
                        </button>
                    </div>

                </form>

            </div>

            <div class="card-footer text-center bg-white border-0">
                <small>
                    Already have an account?
                    <a href="{{ route('login') }}" class="fw-semibold">Sign In</a>
                </small>
            </div>
        </div>

    </div>
</div>

</div>
@endsection