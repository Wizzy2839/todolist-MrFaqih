<x-guest-layout>
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-teal-500 to-slate-800"></div>

    <div class="pt-2 pb-4">
        <div class="text-center mb-6">
            <h2 class="font-bold text-xl text-slate-800 tracking-tight">
                ACCOUNT <span class="text-teal-600">RECOVERY</span>
            </h2>
            <p class="text-[10px] font-mono text-slate-400 mt-1 bg-slate-50 inline-block px-2 py-0.5 rounded border border-slate-100">
                RESET ACCESS CREDENTIALS
            </p>
        </div>

        <div class="mb-6 text-xs text-slate-500 leading-relaxed text-center border-l-2 border-teal-500 pl-3 bg-slate-50 py-2 rounded-r-lg">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">
                    Email Address
                </label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                    class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 block p-2.5 transition duration-200 placeholder-slate-400"
                    placeholder="name@company.com">
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div class="flex items-center justify-between mt-6 pt-4 border-t border-slate-100">
                <a class="text-xs text-slate-400 hover:text-teal-600 transition-colors duration-200 font-medium flex items-center gap-1" href="{{ route('login') }}">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Login
                </a>

                <button type="submit" class="bg-slate-800 hover:bg-teal-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-lg shadow-teal-900/10 transition-all duration-300 transform hover:-translate-y-0.5 text-xs uppercase tracking-wider">
                    {{ __('Email Password Reset Link') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>