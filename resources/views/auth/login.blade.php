@extends('layouts.app')

@section('title', 'Login')

@push('styles')
<style>
    .password-input-wrap {
        position: relative;
    }

    .password-input-wrap .login-input {
        padding-right: 45px;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #777;
        cursor: pointer;
        padding: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 5;
        font-size: 18px;
        line-height: 1;
    }

    /* eye icon must NOT inherit the left-side input-icon styling of .login-input-wrap i */
    .password-input-wrap .password-toggle i {
        position: static;
        left: auto;
        right: auto;
        top: auto;
        transform: none;
        margin: 0;
        pointer-events: none;
        color: inherit;
        font-size: inherit;
    }

    .password-toggle:hover {
        color: #222;
    }

    .password-toggle:focus-visible {
        outline: 2px solid #777;
        border-radius: 4px;
    }
</style>
@endpush

@section('content')

    <div class="login-page">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-4 col-md-6">

                    <div class="login-card">

                        {{-- Heading --}}
                        <div class="text-center mb-4">

                            <h3 class="login-title">
                                Sign In
                            </h3>

                            <p class="login-subtitle">
                                Access your account to continue
                            </p>

                        </div>



                        {{-- Error --}}
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 py-2">
                                {{ $errors->first() }}
                            </div>
                        @endif



                        {{-- Form --}}
                        <form method="POST" action="{{ route('login') }}">

                            @csrf


                            {{-- Phone Number --}}
                            <div class="mb-3">

                                <label class="login-label">
                                    Phone Number
                                </label>

                                <div class="login-input-wrap">

                                    <i class="bi bi-telephone"></i>

                                    <input type="tel" name="phone" value="{{ old('phone') }}" required autofocus
                                        placeholder="Enter phone number" class="form-control login-input">

                                </div>

                            </div>



                            {{-- Password --}}
                            <div class="mb-3">

                                <label class="login-label">
                                    Password
                                </label>

                                <div class="login-input-wrap password-input-wrap">

                                    <i class="bi bi-lock"></i>

                                    <input type="password" name="password" id="password" required
                                        placeholder="Enter password" class="form-control login-input">

                                    <button type="button"
                                        class="password-toggle"
                                        onclick="togglePassword('password', 'password-eye')"
                                        aria-label="Show password">
                                        <i class="bi bi-eye" id="password-eye"></i>
                                    </button>

                                </div>

                            </div>



                            {{-- Remember --}}
                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div class="form-check">

                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">

                                    <label class="form-check-label" for="remember">

                                        Remember me

                                    </label>

                                </div>

                            </div>



                            {{-- Button --}}
                            <button type="submit" class="login-btn">

                                Login

                                <i class="bi bi-arrow-right ms-2"></i>

                            </button>

                        </form>



                        {{-- Bottom --}}
                        <div class="text-center mt-4">

                            {{-- <a href="{{ route('login.otp') }}" class="login-link">

                                Login with OTP

                            </a> --}}

                            <div class="mt-2 login-bottom-text">

                                Don’t have an account?

                                <a href="{{ route('register') }}" class="login-link">

                                    Create Account

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection


@push('scripts')
<script>
function togglePassword(inputId, iconId) {
    var passwordInput = document.getElementById(inputId);
    var eyeIcon = document.getElementById(iconId);
    if (!passwordInput || !eyeIcon) return;
    var toggleButton = eyeIcon.closest('button');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('bi-eye');
        eyeIcon.classList.add('bi-eye-slash');
        toggleButton.setAttribute('aria-label', 'Hide password');
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('bi-eye-slash');
        eyeIcon.classList.add('bi-eye');
        toggleButton.setAttribute('aria-label', 'Show password');
    }
}
</script>
@endpush