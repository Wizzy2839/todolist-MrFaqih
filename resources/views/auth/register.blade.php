<x-guest-layout>
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-teal-500 to-slate-800"></div>

    <div class="pt-2 pb-4">
        <div class="text-center mb-6">
            <h2 class="font-bold text-xl text-slate-800 tracking-tight">
                JOIN <span class="text-teal-600">WORKSPACE</span>
            </h2>
            <p class="text-[10px] font-mono text-slate-400 mt-1 bg-slate-50 inline-block px-2 py-0.5 rounded border border-slate-100">
                NEW PERSONNEL REGISTRATION
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">
                    Full Name
                </label>
                <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" 
                    class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 block p-2.5 transition duration-200 placeholder-slate-400"
                    placeholder="Enter your full name">
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <label for="email" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">
                    Email Address
                </label>
                <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" 
                    class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 block p-2.5 transition duration-200 placeholder-slate-400"
                    placeholder="name@company.com">
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div>
                <label for="password" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">
                    Password
                </label>
                <input id="password" type="password" name="password" required autocomplete="new-password" 
                    class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 block p-2.5 transition duration-200 placeholder-slate-400"
                    placeholder="Create a secure password">
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">
                    Confirm Password
                </label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                    class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 block p-2.5 transition duration-200 placeholder-slate-400"
                    placeholder="Retype password">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>

            <div class="flex items-center justify-between mt-6 pt-4 border-t border-slate-100">
                <a class="text-xs text-slate-400 hover:text-teal-600 transition-colors duration-200 font-medium" href="{{ route('login') }}">
                    {{ __('Already have an ID?') }}
                </a>

                <button type="submit" class="bg-slate-800 hover:bg-teal-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-lg shadow-teal-900/10 transition-all duration-300 transform hover:-translate-y-0.5 text-xs uppercase tracking-wider">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>