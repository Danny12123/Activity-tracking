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
                            <i class="bi bi-person-plus display-1 opacity-75"></i>
                        </div>
                        <h1 class="display-4 fw-bold mb-3">Join Our Team</h1>
                        <p class="lead">Create your account to access the application support portal</p>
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
                                    <span>Team Collaboration</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right side - Registration Form -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center">
            <div class="w-100 px-4" style="max-width: 500px;">
                <!-- Logo/Brand -->
                <div class="text-center mb-5">
                    <i class="bi bi-person-plus text-primary" style="font-size: 3rem;"></i>
                    <h1 class="h3 text-gray-800 mt-3">Create Your Account</h1>
                    <p class="text-muted">Join the application support team</p>
                </div>

                <!-- Registration Form -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Name Field -->
                            <div class="mb-4">
                                <label for="name" class="form-label fw-semibold text-gray-700">
                                    <i class="bi bi-person me-2"></i>Full Name
                                </label>
                                <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                       placeholder="Enter your full name">
                                @error('name')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="bi bi-exclamation-circle me-2"></i>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
                            </div>

                            <!-- Contact Information Section -->
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="phone" class="form-label fw-semibold text-gray-700">
                                        <i class="bi bi-phone me-2"></i>Phone Number
                                    </label>
                                    <input id="phone" type="text" class="form-control form-control-lg @error('phone') is-invalid @enderror" 
                                           name="phone" value="{{ old('phone') }}"
                                           placeholder="+1234567890">
                                    @error('phone')
                                        <div class="invalid-feedback d-flex align-items-center">
                                            <i class="bi bi-exclamation-circle me-2"></i>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="position" class="form-label fw-semibold text-gray-700">
                                        <i class="bi bi-briefcase me-2"></i>Position
                                    </label>
                                    <input id="position" type="text" class="form-control form-control-lg @error('position') is-invalid @enderror" 
                                           name="position" value="{{ old('position') }}"
                                           placeholder="Your position">
                                    @error('position')
                                        <div class="invalid-feedback d-flex align-items-center">
                                            <i class="bi bi-exclamation-circle me-2"></i>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Department Field -->
                            <div class="mb-4">
                                <label for="department" class="form-label fw-semibold text-gray-700">
                                    <i class="bi bi-building me-2"></i>Department
                                </label>
                                <select id="department" class="form-control form-control-lg @error('department') is-invalid @enderror" 
                                        name="department">
                                    <option value="">Select Department</option>
                                    <option value="IT Support" {{ old('department') == 'IT Support' ? 'selected' : '' }}>IT Support</option>
                                    <option value="Application Support" {{ old('department') == 'Application Support' ? 'selected' : '' }}>Application Support</option>
                                    <option value="Technical Support" {{ old('department') == 'Technical Support' ? 'selected' : '' }}>Technical Support</option>
                                    <option value="Customer Support" {{ old('department') == 'Customer Support' ? 'selected' : '' }}>Customer Support</option>
                                    <option value="Development" {{ old('department') == 'Development' ? 'selected' : '' }}>Development</option>
                                    <option value="Operations" {{ old('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
                                </select>
                                @error('department')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="bi bi-exclamation-circle me-2"></i>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold text-gray-700">
                                    <i class="bi bi-envelope me-2"></i>Email Address
                                </label>
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required autocomplete="email"
                                       placeholder="Enter your work email">
                                @error('email')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="bi bi-exclamation-circle me-2"></i>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
                            </div>

                            <!-- Password Fields -->
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="password" class="form-label fw-semibold text-gray-700">
                                        <i class="bi bi-lock me-2"></i>Password
                                    </label>
                                    <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                           name="password" required autocomplete="new-password"
                                           placeholder="Create password">
                                    @error('password')
                                        <div class="invalid-feedback d-flex align-items-center">
                                            <i class="bi bi-exclamation-circle me-2"></i>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="password-confirm" class="form-label fw-semibold text-gray-700">
                                        <i class="bi bi-shield-lock me-2"></i>Confirm Password
                                    </label>
                                    <input id="password-confirm" type="password" class="form-control form-control-lg" 
                                           name="password_confirmation" required autocomplete="new-password"
                                           placeholder="Confirm password">
                                </div>
                            </div>

                            <!-- Password Requirements -->
                            <div class="alert alert-info bg-light border-0">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Password must be at least 8 characters long and include uppercase, lowercase, and numbers.
                                </small>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg py-3 fw-semibold">
                                    <i class="bi bi-person-plus me-2"></i>Create Account
                                </button>
                            </div>
                        </form>

                        <!-- Terms and Conditions -->
                        <div class="mt-4 text-center">
                            <small class="text-muted">
                                By creating an account, you agree to our 
                                <a href="#" class="text-decoration-none">Terms of Service</a> and 
                                <a href="#" class="text-decoration-none">Privacy Policy</a>
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Login Link -->
                <div class="text-center mt-4">
                    <p class="text-muted">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-decoration-none text-primary fw-semibold">Sign in</a>
                    </p>
                </div>

                <!-- App Info -->
                <div class="text-center mt-5">
                    <small class="text-muted">
                        <i class="bi bi-shield-check me-1"></i>
                        Secure registration 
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
select.form-control-lg {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 1rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
}
</style>

<script>
// Simple password strength indicator (optional enhancement)
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strengthIndicator = document.getElementById('password-strength');
    
    if (password.length === 0) {
        strengthIndicator.textContent = '';
    } else if (password.length < 8) {
        strengthIndicator.textContent = 'Weak';
        strengthIndicator.className = 'text-danger';
    } else if (password.length < 12) {
        strengthIndicator.textContent = 'Medium';
        strengthIndicator.className = 'text-warning';
    } else {
        strengthIndicator.textContent = 'Strong';
        strengthIndicator.className = 'text-success';
    }
});
</script>
@endsection