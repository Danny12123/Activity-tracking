@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row min-vh-100">
        <!-- Left side - Background Image/Color -->
        <div class="col-lg-6 d-none d-lg-block">
            <div class="position-relative h-100 bg-gradient-primary">
                <div class="position-absolute top-0 start-0 w-100 h-100">
                    <div class="h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
                </div>
                <div class="position-relative h-100 d-flex align-items-center justify-content-center text-white p-5">
                    <div class="text-center">
                        <div class="mb-4">
                            <i class="bi bi-shield-lock display-1 opacity-75"></i>
                        </div>
                        <h1 class="display-4 fw-bold mb-3">Application Support Portal</h1>
                        <p class="lead">Track, manage, and optimize your team's daily activities</p>
                        <div class="mt-5">
                            <div class="d-flex justify-content-center gap-4">
                                <div class="text-center">
                                    <i class="bi bi-activity fs-2 d-block mb-2"></i>
                                    <span>Activity Tracking</span>
                                </div>
                                <div class="text-center">
                                    <i class="bi bi-graph-up fs-2 d-block mb-2"></i>
                                    <span>Performance Reports</span>
                                </div>
                                <div class="text-center">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    <span>Team Management</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right side - Login Form -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center">
            <div class="w-100 px-4" style="max-width: 450px;">
                <!-- Logo/Brand -->
                <div class="text-center mb-5">
                    <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                    <h1 class="h3 text-gray-800 mt-3">Sign In to Your Account</h1>
                    <p class="text-muted">Welcome back! Please enter your details</p>
                </div>

                <!-- Login Form -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email Field -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold text-gray-700">
                                    <i class="bi bi-envelope me-2"></i>Email Address
                                </label>
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                       placeholder="Enter your email address">
                                @error('email')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="bi bi-exclamation-circle me-2"></i>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
                            </div>

                            <!-- Password Field -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold text-gray-700">
                                    <i class="bi bi-lock me-2"></i>Password
                                </label>
                                <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                       name="password" required autocomplete="current-password"
                                       placeholder="Enter your password">
                                @error('password')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="bi bi-exclamation-circle me-2"></i>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="remember">
                                        Remember me
                                    </label>
                                </div>
                                @if (Route::has('password.request'))
                                    <a class="text-decoration-none text-primary" href="{{ route('password.request') }}">
                                        Forgot password?
                                    </a>
                                @endif
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg py-3 fw-semibold">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                                </button>
                            </div>
                        </form>

                        
                    </div>
                </div>

                <!-- Additional Links -->
                <div class="text-center mt-4">
                    <p class="text-muted">
                        Don't have an account? 
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="text-decoration-none text-primary fw-semibold">Sign up</a>
                        @else
                            <span class="text-muted">Contact administrator</span>
                        @endif
                    </p>
                </div>

                <!-- App Info -->
                <div class="text-center mt-5">
                    <small class="text-muted">
                        <i class="bi bi-shield-check me-1"></i>
                        Secure login powered by NPNTU Technologies
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.min-vh-100 {
    min-height: 100vh;
}
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.card {
    border-radius: 16px;
}
.form-control-lg {
    padding: 12px 16px;
    border-radius: 12px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}
.form-control-lg:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
.btn-lg {
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}
</style>
@endsection