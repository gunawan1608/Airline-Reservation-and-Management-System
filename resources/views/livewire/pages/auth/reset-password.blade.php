<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;

        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div>
    <!-- Welcome message -->
    <div class="text-center mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">🔐 Set New Password</h3>
        <p class="text-sm text-gray-500">Create a secure password to regain access to your account</p>
    </div>

    <!-- Security info -->
    <div class="mb-6 p-4 bg-green-50 rounded-lg border-l-4 border-green-400">
        <div class="flex items-start">
            <div class="text-green-400 mr-3 mt-0.5">🛡️</div>
            <div>
                <p class="text-sm text-green-800 font-medium mb-1">Secure Reset Process</p>
                <p class="text-xs text-green-700">
                    You're using a secure password reset link. Choose a strong password to keep your account safe.
                </p>
            </div>
        </div>
    </div>

    <form wire:submit="resetPassword" class="space-y-5">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="📧 Email Address" class="text-gray-700 font-medium" />
            <x-text-input wire:model="email" id="email" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-gray-50" 
                type="email" name="email" required autofocus autocomplete="username" readonly />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="🔒 New Password" class="text-gray-700 font-medium" />
            <x-text-input wire:model="password" id="password" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                type="password" name="password" required autocomplete="new-password" 
                placeholder="Create a strong password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="🔐 Confirm New Password" class="text-gray-700 font-medium" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                type="password" name="password_confirmation" required autocomplete="new-password" 
                placeholder="Confirm your new password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Password requirements -->
        <div class="p-3 bg-blue-50 rounded-lg border-l-4 border-blue-400">
            <div class="flex items-start">
                <div class="text-blue-400 mr-2 mt-0.5">💡</div>
                <div>
                    <p class="text-sm text-blue-800 font-medium mb-1">Password Requirements</p>
                    <ul class="text-xs text-blue-700 space-y-0.5">
                        <li>• At least 8 characters long</li>
                        <li>• Mix of uppercase and lowercase letters</li>
                        <li>• Include numbers and special characters</li>
                        <li>• Avoid common words or personal information</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Reset Password Button -->
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:ring-4 focus:ring-blue-300 font-semibold text-white rounded-lg transition-all duration-200 transform hover:scale-[1.02]">
                🔄 Update Password & Sign In
            </x-primary-button>
        </div>
    </form>

    <!-- Back to login -->
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Remember your password? 
            <a href="{{ route('login') }}" wire:navigate class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                Back to login
            </a>
        </p>
    </div>
</div>
