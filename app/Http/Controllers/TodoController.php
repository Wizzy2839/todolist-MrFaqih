<?php
namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->todos();

        // 1. Fitur Search
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 2. Fitur Filter Kategori
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // 3. Fitur Filter Status (Pending/Done)
        if ($request->has('status') && $request->status != '') {
            $status = $request->status == 'completed' ? true : false;
            $query->where('is_completed', $status);
        }

        // Sorting Default
        $todos = $query->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
                    ->orderBy('deadline', 'asc')
                    ->get();
                    
        return view('assignments.index', compact('todos'));
    }

    // 2. FUNGSI BARU UNTUK DASHBOARD (STATISTIK)
    public function dashboard()
    {
        $user = Auth::user();
        
        $total = $user->todos()->count();
        $completed = $user->todos()->where('is_completed', true)->count();
        $pending = $user->todos()->where('is_completed', false)->count();
        
        // Hitung persentase untuk Diagram
        $percentage = $total > 0 ? round(($completed / $total) * 100) : 0;

        return view('dashboard', compact('total', 'completed', 'pending', 'percentage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|string', // Validasi Kategori
            'priority' => 'required|in:low,medium,high',
            'deadline' => 'required|date', // Laravel otomatis handle datetime
        ]);

        Auth::user()->todos()->create($request->all());

        return redirect()->route('assignments.index');
    }

    public function update(Request $request, Todo $todo)
    {
        if ($todo->user_id !== Auth::id()) { abort(403); }

        if ($request->has('title')) {
            $todo->update($request->validate([
                'title' => 'required|max:255',
                'category' => 'required|string',
                'priority' => 'required|in:low,medium,high',
                'deadline' => 'required|date',
            ]));
            return redirect()->back();
        }

        $todo->update(['is_completed' => !$todo->is_completed]);
        return redirect()->back();
    }

    public function destroy(Todo $todo)
    {
        if ($todo->user_id !== Auth::id()) { abort(403); }
        $todo->delete();
        return redirect()->back();
    }
}