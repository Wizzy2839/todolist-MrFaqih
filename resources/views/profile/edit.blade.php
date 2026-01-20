<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm font-medium">
            <span class="text-slate-400">Account</span>
            <span class="text-slate-300">/</span>
            <span class="text-teal-700 font-bold">Profile Settings</span>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-8">

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative">
            <div class="h-1 w-full bg-gradient-to-r from-teal-500 to-slate-800"></div>
            
            <div class="p-6 md:p-8">
                <div class="flex items-center gap-2 mb-6 border-b border-slate-100 pb-4">
                    <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest">
                        Basic Information
                    </h3>
                </div>

                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 md:p-8">
                <div class="flex items-center gap-2 mb-6 border-b border-slate-100 pb-4">
                    <div class="w-2 h-2 bg-slate-400 rounded-full"></div>
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest">
                        Security & Password
                    </h3>
                </div>

                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        <div class="bg-rose-50/50 rounded-xl shadow-sm border border-rose-100 overflow-hidden">
            <div class="p-6 md:p-8">
                <div class="flex items-center gap-2 mb-6 border-b border-rose-200/60 pb-4">
                    <div class="w-2 h-2 bg-rose-500 rounded-full animate-pulse"></div>
                    <h3 class="text-xs font-bold text-rose-600 uppercase tracking-widest">
                        Danger Zone
                    </h3>
                </div>

                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>

    </div>
</x-app-layout>