<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Welcome message -->
    <div class="text-center mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Crew Member Login</h3>
        <p class="text-sm text-gray-500">Access your flight dashboard and manage your journey</p>
    </div>

    <form wire:submit="login" class="space-y-5">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email Address" class="text-gray-700 font-medium" />
            <x-text-input wire:model="form.email" id="email" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                type="email" name="email" required autofocus autocomplete="username" 
                placeholder="Enter your email address" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Password" class="text-gray-700 font-medium" />
            <x-text-input wire:model="form.password" id="password" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                type="password" name="password" required autocomplete="current-password" 
                placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" 
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 focus:ring-2" name="remember">
                <span class="ms-2 text-sm text-gray-600">Keep me signed in</span>
            </label>
            
            @if (Route::has('password.request'))
                <a class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors" 
                   href="{{ route('password.request') }}" wire:navigate>
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:ring-4 focus:ring-blue-300 font-semibold text-white rounded-lg transition-all duration-200 transform hover:scale-[1.02]">
                Take Off - Sign In
            </x-primary-button>
        </div>
    </form>

    <!-- Register link -->
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            New to SkyLine Airways? 
            <a href="{{ route('register') }}" wire:navigate class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                Join our crew
            </a>
        </p>
    </div>

    <!-- Additional info -->
    <div class="mt-4 p-3 bg-blue-50 rounded-lg border-l-4 border-blue-400">
        <div class="flex items-center">
            <div class="text-blue-400 mr-2">ℹ️</div>
            <p class="text-xs text-blue-700">
                <strong>Security Notice:</strong> Your login credentials are encrypted and secure. 
                We prioritize the safety of your personal information.
            </p>
        </div>
    </div>
</div>
