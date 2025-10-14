<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <!-- Welcome message -->
    <div class="text-center mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Join Our Crew</h3>
        <p class="text-sm text-gray-500">Create your account and start your aviation journey with us</p>
    </div>

    <form wire:submit="register" class="space-y-5">
        <!-- Name -->
        <div>
            <x-input-label for="name" value="Full Name" class="text-gray-700 font-medium" />
            <x-text-input wire:model="name" id="name" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                type="text" name="name" required autofocus autocomplete="name" 
                placeholder="Enter your full name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email Address" class="text-gray-700 font-medium" />
            <x-text-input wire:model="email" id="email" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                type="email" name="email" required autocomplete="username" 
                placeholder="Enter your email address" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Password" class="text-gray-700 font-medium" />
            <x-text-input wire:model="password" id="password" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                type="password" name="password" required autocomplete="new-password" 
                placeholder="Create a secure password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="Confirm Password" class="text-gray-700 font-medium" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                type="password" name="password_confirmation" required autocomplete="new-password" 
                placeholder="Confirm your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Terms and Conditions -->
        <div class="p-3 bg-amber-50 rounded-lg border-l-4 border-amber-400">
            <div class="flex items-start">
                <div class="text-amber-400 mr-2 mt-0.5">!</div>
                <p class="text-xs text-amber-700">
                    By creating an account, you agree to our Terms of Service and Privacy Policy. 
                    Your information will be used to provide you with the best flight experience.
                </p>
            </div>
        </div>

        <!-- Register Button -->
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:ring-4 focus:ring-blue-300 font-semibold text-white rounded-lg transition-all duration-200 transform hover:scale-[1.02]">
                Launch My Journey - Register
            </x-primary-button>
        </div>

        <!-- Login link -->
        <div class="text-center pt-2">
            <p class="text-sm text-gray-600">
                Already part of our crew? 
                <a href="{{ route('login') }}" wire:navigate class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                    Sign in here
                </a>
            </p>
        </div>
    </form>

    <!-- Benefits section -->
    <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg border border-blue-200">
        <h4 class="text-sm font-semibold text-blue-800 mb-2">Member Benefits</h4>
        <ul class="text-xs text-blue-700 space-y-1">
            <li>• Priority booking and seat selection</li>
            <li>• Exclusive member-only deals and discounts</li>
            <li>• Real-time flight updates and notifications</li>
            <li>• 24/7 customer support access</li>
        </ul>
    </div>
</div>
