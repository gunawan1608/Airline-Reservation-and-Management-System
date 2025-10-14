<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div>
    <!-- Welcome message -->
    <div class="text-center mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">🔑 Password Recovery</h3>
        <p class="text-sm text-gray-500">Let's get you back on board safely</p>
    </div>

    <div class="mb-6 p-4 bg-blue-50 rounded-lg border-l-4 border-blue-400">
        <div class="flex items-start">
            <div class="text-blue-400 mr-3 mt-0.5">✈️</div>
            <div>
                <p class="text-sm text-blue-800 font-medium mb-1">Flight Plan Interrupted?</p>
                <p class="text-xs text-blue-700">
                    No worries! Enter your email address and we'll send you a secure link to reset your password. 
                    You'll be back in the cockpit in no time.
                </p>
            </div>
        </div>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="space-y-5">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="📧 Email Address" class="text-gray-700 font-medium" />
            <x-text-input wire:model="email" id="email" 
                class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                type="email" name="email" required autofocus 
                placeholder="Enter your registered email address" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Send Reset Link Button -->
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:ring-4 focus:ring-blue-300 font-semibold text-white rounded-lg transition-all duration-200 transform hover:scale-[1.02]">
                🚁 Send Recovery Link
            </x-primary-button>
        </div>
    </form>

    <!-- Back to login -->
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Remember your password? 
            <a href="{{ route('login') }}" wire:navigate class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                Return to login
            </a>
        </p>
    </div>

    <!-- Security notice -->
    <div class="mt-4 p-3 bg-green-50 rounded-lg border-l-4 border-green-400">
        <div class="flex items-center">
            <div class="text-green-400 mr-2">🛡️</div>
            <p class="text-xs text-green-700">
                <strong>Security First:</strong> Password reset links expire after 60 minutes for your protection. 
                Check your spam folder if you don't receive the email within a few minutes.
            </p>
        </div>
    </div>
</div>
