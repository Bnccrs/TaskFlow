<style>
    .logo-css {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        margin-bottom: 2rem;
        text-align: center;
    }
    
    .logo-icon {
        width: 64px;
        height: 64px;
        background-color: #E6F7FF;
        border: 2px solid #A8D8EA;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #4DB8E8;
        box-shadow: 0 4px 6px rgba(168, 216, 234, 0.2);
        transform: rotate(-5deg);
        transition: transform 0.3s ease;
    }
    
    .logo-icon:hover {
        transform: rotate(0deg) scale(1.05);
    }
    
    .logo-text {
        font-family: 'Segoe UI', 'Nunito Sans', sans-serif;
        font-size: 28px;
        font-weight: 700;
        color: #2D3748;
        letter-spacing: 0.5px;
        background: linear-gradient(90deg, #4DB8E8, #B8EBD6);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .logo-sub {
        font-family: 'Segoe UI', 'Nunito Sans', sans-serif;
        font-size: 14px;
        font-weight: 400;
        color: #718096;
        margin-top: -8px;
    }
    
    .register-link {
        display: inline-block;
        margin-left: 1rem;
        padding: 0.5rem 1rem;
        background-color: #4DB8E8;
        color: white;
        border-radius: 0.375rem;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }
    
    .register-link:hover {
        background-color: #3AA7D6;
    }
</style>

<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <div class="logo-css">
                <div class="logo-icon">✓</div>
                <div class="logo-text">TaskFlow</div>
                <div class="logo-sub">Seu gerenciador de tarefas intuitivo</div>
            </div>
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Senha') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-sm text-gray-600">{{ __('Lembrar de mim') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        {{ __('Esqueceu sua senha?') }}
                    </a>
                @endif

                <div class="flex items-center">
                    <a href="{{ route('register') }}" class="register-link text-sm">
                        {{ __('Registre-se') }}
                    </a>
                    <x-button class="ms-4">
                        {{ __('Login') }}
                    </x-button>
                </div>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>