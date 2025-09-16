<x-guest-layout>
    <!-- Page Title -->
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Confirm Password</h2>
        <p class="text-sm text-gray-500">Please confirm your password to continue</p>
    </div>

    <div class="mb-6 text-sm text-gray-600 bg-gray-50 p-4 rounded-lg border border-gray-200">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Password') }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input id="password" 
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all duration-200"
                       type="password"
                       name="password"
                       required 
                       autocomplete="current-password"
                       placeholder="Enter your password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="space-y-6">
            <button type="submit" class="w-full bg-slate-900 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 hover:shadow-md transition-all duration-200">
                {{ __('Confirm Password') }}
            </button>
            
            <div class="text-center">
                <a class="text-sm text-blue-600 hover:underline transition-colors" href="{{ route('login') }}">
                    {{ __('Back to Sign In') }}
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
