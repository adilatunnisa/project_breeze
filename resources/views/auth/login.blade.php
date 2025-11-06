<x-guest-layout>
    <!-- Slot logo dikosongkan agar logo Laravel tidak muncul -->
    <x-slot name="logo"></x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffffff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            box-shadow: inset 0 0 1000px rgba(0, 0, 0, 0.05);
        }

        .min-h-screen {
            display: contents;
        }

        .login-card {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .login-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            font-size: 2rem;
            font-weight: 600;
            color: #312e81; 
        }

        .close-button {
            cursor: pointer;
            font-size: 1.5rem;
            color: #9ca3af;
            border: none;
            background: none;
            padding: 5px;
            border-radius: 50%;
            transition: background-color 0.2s;
        }

        .close-button:hover {
            background-color: #f3f4f6;
        }

        .custom-input {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 14px 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            height: 58px;
            font-size: 1rem;
            background-color: #f9fafb;
        }

        .custom-input:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 1px #8b5cf6;
            outline: none;
            background-color: white;
        }

        .input-with-icon {
            position: relative;
        }

        .custom-primary-button {
            display: block;
            width: 100%;
            padding: 18px 20px;
            background: #8b5cf6;
            color: white;
            font-weight: 600;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(139, 92, 246, 0.5);
            margin-top: 20px;
        }

        .custom-primary-button:hover {
            background: #7c3aed;
            box-shadow: 0 15px 25px rgba(124, 58, 237, 0.6);
        }

        .forgot-link {
            font-size: 0.85rem;
            color: #8b5cf6;
            font-weight: 500;
            text-decoration: none;
            display: block;
            padding-top: 10px;
            text-align: center;
        }

        .forgot-link:hover {
            color: #7c3aed;
        }

        .signup-text {
            font-size: 0.9rem;
            margin-top: 30px;
            color: #9ca3af;
            text-align: center;
        }

        .signup-link {
            color: #8b5cf6;
            font-weight: 600;
            text-decoration: none;
        }

        .signup-link:hover {
            text-decoration: underline;
        }

        .password-toggle-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            cursor: pointer;
            font-size: 1rem;
        }
    </style>

    <div class="login-card">
        <div class="login-header">
            <h2>Log in</h2>
            <button class="close-button" aria-label="Close form">&times;</button>
        </div>

        <x-auth-session-status class="mb-4 text-red-600" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <x-text-input 
                    id="email" 
                    class="block w-full custom-input" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                    autocomplete="off" 
                    placeholder="E-mail"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-4 input-with-icon">
                <x-text-input 
                    id="password" 
                    class="block w-full custom-input"
                    type="password"
                    name="password"
                    required 
                    autocomplete="current-password" 
                    placeholder="Password"
                />
                <span class="password-toggle-icon" onclick="togglePasswordVisibility()">
                    <i class="fas fa-eye"></i>
                </span>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="text-center">
                @if (Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                @endif
            </div>

            <button type="submit" class="custom-primary-button">
                {{ __('Login') }}
            </button>

            <div class="signup-text">
                 Already have an account? 
                 <a class="signup-link" href="{{ route('register') }}">
                    Sign up
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>

<script>
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('password');
        const icon = document.querySelector('.password-toggle-icon i');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
