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

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-label for="name" value="{{ __('Seu Nome') }}" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Senha') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="{{ __('Confirme sua senha') }}" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" required />

                            <div class="ms-2">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                    {{ __('Já tem uma conta?') }}
                </a>

                <x-button class="ms-4">
                    {{ __('Criar Conta') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
