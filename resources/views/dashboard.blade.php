<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm font-medium">
            <span class="text-slate-400">Workspace</span>
            <span class="text-slate-300">/</span>
            <span class="text-teal-700 font-bold">Analytics & Stats</span>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto space-y-6">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-16 h-16 bg-slate-50 rounded-bl-full -mr-2 -mt-2 transition-transform group-hover:scale-110"></div>
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 relative z-10">Total Assignments</h3>
                <div class="flex items-end gap-2 relative z-10">
                    <span class="text-4xl font-bold text-slate-800">{{ $total }}</span>
                    <span class="text-xs font-mono text-slate-400 mb-1.5">Files</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-16 h-16 bg-teal-50 rounded-bl-full -mr-2 -mt-2 transition-transform group-hover:scale-110"></div>
                <h3 class="text-[10px] font-bold text-teal-600 uppercase tracking-widest mb-2 relative z-10">Completed</h3>
                <div class="flex items-end gap-2 relative z-10">
                    <span class="text-4xl font-bold text-teal-600">{{ $completed }}</span>
                    <span class="text-xs font-mono text-teal-400 mb-1.5">Done</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-16 h-16 bg-rose-50 rounded-bl-full -mr-2 -mt-2 transition-transform group-hover:scale-110"></div>
                <h3 class="text-[10px] font-bold text-rose-500 uppercase tracking-widest mb-2 relative z-10">Pending</h3>
                <div class="flex items-end gap-2 relative z-10">
                    <span class="text-4xl font-bold text-rose-600">{{ $pending }}</span>
                    <span class="text-xs font-mono text-rose-400 mb-1.5">Remaining</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="md:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-8 flex flex-col justify-between relative overflow-hidden">
                <div class="h-1 w-full bg-gradient-to-r from-teal-500 to-slate-800 absolute top-0 left-0"></div>
                
                <div class="mb-6">
                    <h3 class="text-sm font-bold text-slate-800">Completion Rate</h3>
                    <p class="text-xs text-slate-500 mt-1">Real-time visual representation of your task efficiency.</p>
                </div>

                <div class="flex items-center justify-center md:justify-start gap-10">
                    <div class="relative w-40 h-40 rounded-full flex items-center justify-center shadow-inner"
                         style="background: conic-gradient(#0d9488 {{ $percentage }}%, #f1f5f9 {{ $percentage }}% 100%);">
                        <div class="w-28 h-28 bg-white rounded-full flex flex-col items-center justify-center shadow-sm">
                            <span class="text-2xl font-bold text-slate-800">{{ $percentage }}%</span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase">Rate</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 bg-teal-600 rounded-sm"></div>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-slate-700">Completed Tasks</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $completed }} items</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 bg-slate-200 rounded-sm"></div>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-slate-700">In Progress</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $pending }} items</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 rounded-xl border border-slate-800 shadow-lg p-8 flex flex-col justify-center text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>

                <div class="relative z-10">
                    <div class="w-10 h-10 bg-teal-500 rounded flex items-center justify-center mb-4 text-slate-900 shadow-lg shadow-teal-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold">System Status: <span class="text-teal-400">ONLINE</span></h3>
                    <p class="text-slate-400 text-sm mt-2 leading-relaxed">
                        @if($pending == 0 && $total > 0)
                            All systems nominal. Queue is clear. Great efficiency.
                        @elseif($pending > 5)
                            High workload detected. Prioritize critical tasks immediately.
                        @else
                            Operations normal. Continue executing assigned tasks.
                        @endif
                    </p>
                    
                    <a href="{{ route('assignments.index') }}" class="mt-6 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-teal-400 hover:text-teal-300 transition">
                        Go to Assignments <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>