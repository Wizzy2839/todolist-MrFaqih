<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm font-medium">
            <span class="text-slate-400">Workspace</span>
            <span class="text-slate-300">/</span>
            <span class="text-teal-700 font-bold">Assignments Manager</span>
        </div>
    </x-slot>

    <div x-data="{ 
        showDeleteModal: false, 
        showEditModal: false, 
        taskToDelete: null, 
        taskToEdit: { id: '', title: '', category: 'general', priority: 'medium', deadline: '' } 
    }">
        <div class="max-w-6xl mx-auto space-y-8">
            
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                <form method="GET" action="{{ route('assignments.index') }}" class="flex flex-col md:flex-row gap-4 justify-between items-center">
                    
                    <div class="relative w-full md:w-96">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="pl-10 w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 p-2.5 font-mono" 
                            placeholder="SEARCH_PROTOCOL...">
                    </div>

                    <div class="flex gap-2 w-full md:w-auto">
                        <select name="category" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 p-2.5 uppercase font-bold">
                            <option value="">All Categories</option>
                            <option value="project" {{ request('category') == 'project' ? 'selected' : '' }}>Project</option>
                            <option value="personal" {{ request('category') == 'personal' ? 'selected' : '' }}>Personal</option>
                            <option value="urgent" {{ request('category') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                            <option value="meeting" {{ request('category') == 'meeting' ? 'selected' : '' }}>Meeting</option>
                        </select>

                        <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 p-2.5 uppercase font-bold">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        
                        @if(request()->has('search') || request()->has('category') || request()->has('status'))
                        <a href="{{ route('assignments.index') }}" class="px-3 py-2 bg-rose-50 text-rose-600 rounded-lg border border-rose-100 hover:bg-rose-100 flex items-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative group">
                <div class="h-1 w-full bg-gradient-to-r from-teal-500 to-slate-800"></div>
                <div class="p-6">
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 bg-teal-500 rounded-full animate-pulse"></span> New Entry
                    </h3>
                    
                    <form action="{{ route('todos.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                            <div class="md:col-span-4">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Description</label>
                                <input type="text" name="title" required class="w-full bg-slate-50 border-slate-200 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 p-2.5" placeholder="Task details...">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Category</label>
                                <select name="category" class="w-full bg-slate-50 border-slate-200 text-sm rounded-lg focus:ring-teal-500 p-2.5">
                                    <option value="general">General</option>
                                    <option value="project">Project</option>
                                    <option value="personal">Personal</option>
                                    <option value="meeting">Meeting</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Priority</label>
                                <select name="priority" class="w-full bg-slate-50 border-slate-200 text-sm rounded-lg focus:ring-teal-500 p-2.5">
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="low">Low</option>
                                </select>
                            </div>

                            <div class="md:col-span-3">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Deadline</label>
                                <input type="datetime-local" name="deadline" required class="w-full bg-slate-50 border-slate-200 text-sm rounded-lg focus:ring-teal-500 p-2.5 text-slate-600">
                            </div>

                            <div class="md:col-span-1">
                                <button type="submit" class="w-full bg-slate-900 hover:bg-teal-700 text-white p-2.5 rounded-lg transition shadow-lg">
                                    <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="space-y-3">
                @foreach($todos as $todo)
                <div class="group bg-white rounded-lg p-4 border border-slate-200 hover:border-teal-400 transition-all shadow-sm relative overflow-hidden flex flex-col md:flex-row items-start md:items-center gap-4">
                    
                    <div class="absolute left-0 top-0 bottom-0 w-[4px] {{ $todo->is_completed ? 'bg-slate-300' : 'bg-teal-500' }}"></div>

                    <form action="{{ route('todos.update', $todo->id) }}" method="POST" class="pl-3">
                        @csrf @method('PUT')
                        <button type="submit" class="w-6 h-6 rounded border-2 flex items-center justify-center transition {{ $todo->is_completed ? 'bg-slate-300 border-slate-300' : 'border-slate-300 hover:border-teal-500' }}">
                            @if($todo->is_completed) <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg> @endif
                        </button>
                    </form>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase border bg-slate-50 text-slate-500 border-slate-200">
                                {{ $todo->category }}
                            </span>
                            
                            @php
                                $pColor = match($todo->priority) {
                                    'high' => 'text-rose-600 bg-rose-50 border-rose-100',
                                    'medium' => 'text-amber-600 bg-amber-50 border-amber-100',
                                    'low' => 'text-teal-600 bg-teal-50 border-teal-100',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase border {{ $pColor }}">
                                {{ $todo->priority }}
                            </span>
                        </div>

                        <h4 class="text-sm font-bold truncate {{ $todo->is_completed ? 'text-slate-400 line-through' : 'text-slate-800' }}">
                            {{ $todo->title }}
                        </h4>
                        
                        <div class="flex items-center gap-3 mt-1 text-[11px] font-mono text-slate-400">
                            <span class="flex items-center gap-1 {{ $todo->deadline < now() && !$todo->is_completed ? 'text-rose-500 font-bold' : '' }}">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $todo->deadline->format('d M Y, H:i') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pl-3 md:pl-0 border-t md:border-t-0 border-slate-100 pt-2 md:pt-0 w-full md:w-auto justify-end">
                        <button @click="taskToEdit = { id: {{ $todo->id }}, title: @js($todo->title), category: '{{ $todo->category }}', priority: '{{ $todo->priority }}', deadline: '{{ $todo->deadline->format('Y-m-d\TH:i') }}' }; showEditModal = true;" class="p-2 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </button>
                        <button @click="showDeleteModal = true; taskToDelete = {{ $todo->id }}" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
                @endforeach

                @if($todos->isEmpty())
                    <div class="text-center py-12 border-2 border-dashed border-slate-200 rounded-xl">
                        <p class="text-slate-400 text-sm font-mono">NO DATA FOUND IN QUERY.</p>
                    </div>
                @endif
            </div>

            <div x-show="showEditModal" class="fixed inset-0 z-[999] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center px-4" style="display: none;" x-transition>
                <div @click.away="showEditModal = false" class="bg-white rounded-xl w-full max-w-lg overflow-hidden relative">
                    <div class="h-1 w-full bg-amber-500"></div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Edit Configuration</h3>
                        <form :action="'{{ route('todos.update', 'placeholder') }}'.replace('placeholder', taskToEdit.id)" method="POST" class="space-y-4">
                            @csrf @method('PUT')
                            
                            <input type="text" name="title" x-model="taskToEdit.title" required class="w-full bg-slate-50 border-slate-200 rounded-lg p-2.5 text-sm">
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase">Category</label>
                                    <select name="category" x-model="taskToEdit.category" class="w-full bg-slate-50 border-slate-200 rounded-lg p-2.5 text-sm">
                                        <option value="general">General</option>
                                        <option value="project">Project</option>
                                        <option value="personal">Personal</option>
                                        <option value="urgent">Urgent</option>
                                        <option value="meeting">Meeting</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase">Priority</label>
                                    <select name="priority" x-model="taskToEdit.priority" class="w-full bg-slate-50 border-slate-200 rounded-lg p-2.5 text-sm">
                                        <option value="low">Low</option>
                                        <option value="medium">Medium</option>
                                        <option value="high">High</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase">Deadline</label>
                                <input type="datetime-local" name="deadline" x-model="taskToEdit.deadline" required class="w-full bg-slate-50 border-slate-200 rounded-lg p-2.5 text-sm">
                            </div>

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" @click="showEditModal = false" class="px-4 py-2 text-slate-500 hover:bg-slate-100 rounded-lg text-sm">Cancel</button>
                                <button type="submit" class="px-6 py-2 bg-amber-500 text-white font-bold rounded-lg text-sm shadow-lg hover:bg-amber-600">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div x-show="showDeleteModal" class="fixed inset-0 z-[999] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center px-4" style="display: none;" x-transition>
                <div @click.away="showDeleteModal = false" class="bg-white rounded-xl w-full max-w-sm p-6 text-center">
                    <div class="w-12 h-12 bg-rose-50 rounded-full flex items-center justify-center mx-auto mb-4 text-rose-500"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></div>
                    <h3 class="text-lg font-bold text-slate-800">Confirm Deletion</h3>
                    <p class="text-sm text-slate-500 mt-2 mb-6">This action cannot be undone.</p>
                    <div class="flex gap-2">
                        <button @click="showDeleteModal = false" class="flex-1 px-4 py-2 border border-slate-200 rounded-lg text-sm">Cancel</button>
                        <form :action="'{{ route('todos.destroy', 'placeholder') }}'.replace('placeholder', taskToDelete)" method="POST" class="flex-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full px-4 py-2 bg-rose-600 text-white rounded-lg text-sm font-bold shadow-lg hover:bg-rose-700">Delete</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>