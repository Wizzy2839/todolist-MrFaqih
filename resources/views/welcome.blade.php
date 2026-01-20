<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'Inter', sans-serif; }
            .grid-pattern {
                background-size: 40px 40px;
                background-image: linear-gradient(to right, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                                  linear-gradient(to bottom, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            }
        </style>
    </head>
    <body class="antialiased bg-white text-slate-800 h-screen overflow-hidden flex">

        <div class="w-full lg:w-[45%] flex flex-col justify-between p-8 lg:p-12 z-10 bg-white relative">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-slate-900 rounded flex items-center justify-center text-teal-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"></path></svg>
                </div>
                <span class="font-bold text-lg tracking-tight text-slate-900">WORKSPACE<span class="text-teal-600">.OS</span></span>
            </div>

            <div class="space-y-6 max-w-md">
                <div class="inline-flex items-center gap-2 px-2 py-1 rounded border border-slate-200 bg-slate-50 text-[10px] font-mono text-slate-500 uppercase">
                    <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                    System Operational
                </div>
                
                <h1 class="text-4xl lg:text-5xl font-bold text-slate-900 leading-tight tracking-tight">
                    Structured for <br>
                    <span class="text-teal-600">High Efficiency.</span>
                </h1>
                
                <p class="text-slate-500 text-sm leading-relaxed">
                    A minimal industrial task management environment tailored for complex workflows and zero-latency execution.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex justify-center items-center px-6 py-3 bg-slate-900 text-white rounded-lg text-sm font-bold hover:bg-teal-700 transition shadow-lg shadow-slate-900/20">
                                Enter Workspace
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-6 py-3 bg-slate-900 text-white rounded-lg text-sm font-bold hover:bg-teal-700 transition shadow-lg shadow-slate-900/20 gap-2 group">
                                Access Terminal
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-6 py-3 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-50 hover:border-slate-400 transition">
                                    New Account
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>

            <div class="text-xs text-slate-400 font-mono">
                <p>SYS.VER.1.3 // {{ date('Y') }} WORKSPACE_OS</p>
            </div>
        </div>

        <div class="hidden lg:flex w-[55%] bg-slate-900 relative overflow-hidden items-center justify-center">
            <div class="absolute inset-0 grid-pattern opacity-20"></div>
            
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-teal-500 rounded-full blur-[128px] opacity-20"></div>

            <div class="relative w-[80%] max-w-lg z-10 transform rotate-[-5deg] hover:rotate-0 transition-transform duration-700 ease-out">
                <div class="bg-slate-800/90 backdrop-blur-xl border border-slate-700/50 rounded-xl shadow-2xl p-6 relative overflow-hidden">
                    <div class="flex items-center gap-4 mb-6 border-b border-slate-700/50 pb-4">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-rose-500"></div>
                            <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                            <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                        </div>
                        <div class="h-2 w-24 bg-slate-700 rounded-full"></div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 p-3 rounded bg-slate-700/30 border border-slate-700/50">
                            <div class="w-5 h-5 border-2 border-teal-500 rounded"></div>
                            <div class="h-2 w-full bg-slate-600 rounded-full"></div>
                            <div class="w-12 h-4 bg-teal-500/20 rounded border border-teal-500/30"></div>
                        </div>
                        <div class="flex items-center gap-4 p-3 rounded bg-slate-700/30 border border-slate-700/50 opacity-75">
                            <div class="w-5 h-5 border-2 border-slate-500 rounded"></div>
                            <div class="h-2 w-2/3 bg-slate-600 rounded-full"></div>
                            <div class="w-12 h-4 bg-slate-500/20 rounded border border-slate-500/30"></div>
                        </div>
                        <div class="flex items-center gap-4 p-3 rounded bg-slate-700/30 border border-slate-700/50 opacity-50">
                            <div class="w-5 h-5 border-2 border-slate-500 rounded"></div>
                            <div class="h-2 w-3/4 bg-slate-600 rounded-full"></div>
                        </div>
                    </div>

                    <div class="absolute bottom-4 right-4 text-[10px] font-mono text-teal-400 opacity-50">
                        PROCESSING_DATA...
                    </div>
                </div>
            </div>
        </div>

    </body>
</html>