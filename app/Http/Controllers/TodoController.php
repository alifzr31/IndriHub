<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('show-todo');

        $query = User::whereHas('roles', function ($q) {
            $q->where('name', 'like', '%admin%')
              ->where('name', '!=', 'superadmin');
        });
        
        // Fetch all users for the dropdown filter
        $allUsers = (clone $query)->get();

        if ($request->filled('member')) {
            $query->where('id', $request->member);
        }

        $users = $query->withCount([
            'todos as total_todos_count',
            'todos as completed_todos_count' => function ($q) {
                $q->whereNotNull('finish_date');
            }
        ])->with(['todos' => function($q) use ($request) {
            if ($request->status == 'done') {
                $q->whereNotNull('finish_date');
            } elseif ($request->status == 'pending') {
                $q->whereNull('finish_date');
            }

            if ($request->sort == 'priority_desc') {
                $q->orderBy('priority', 'desc'); // high -> medium -> low
            } elseif ($request->sort == 'priority_asc') {
                $q->orderBy('priority', 'asc');  // low -> medium -> high
            } elseif ($request->sort == 'oldest') {
                $q->orderBy('created_at', 'asc');
            } else {
                $q->orderBy('created_at', 'desc');
            }
        }])->get();

        return view('todos.index', compact('users', 'allUsers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create-todo');

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'task' => 'required|string|max:255',
            'priority' => ['required', \Illuminate\Validation\Rule::enum(\App\Enums\TodoPriority::class)],
            'due_date' => 'nullable|date',
        ]);

        $todo = Todo::create($validated);

        if ($request->wantsJson()) {
            $html = view('todos._card', ['todo' => $todo])->render();
            return response()->json(['success' => true, 'html' => $html]);
        }

        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        Gate::authorize('edit-todo');

        $validated = $request->validate([
            'task' => 'required|string|max:255',
            'priority' => ['required', \Illuminate\Validation\Rule::enum(\App\Enums\TodoPriority::class)],
            'due_date' => 'nullable|date',
        ]);

        $todo->update($validated);

        if ($request->wantsJson()) {
            // Need fresh instance with relationships if any, but currently just fields.
            $html = view('todos._card', ['todo' => $todo->fresh()])->render();
            return response()->json(['success' => true, 'html' => $html]);
        }

        return redirect()->back()->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Toggle the finish status of the specified resource.
     */
    public function toggle(Todo $todo)
    {
        Gate::authorize('complete-todo');

        $isDone = !is_null($todo->finish_date);
        
        $todo->update([
            'finish_date' => $isDone ? null : now(),
        ]);

        return response()->json([
            'success' => true,
            'is_done' => !$isDone,
            'message' => !$isDone ? 'Tugas ditandai selesai!' : 'Tugas dikembalikan ke pending.',
        ]);
    }

    /**
     * Move the specified resource to another user.
     */
    public function move(Request $request, Todo $todo)
    {
        Gate::authorize('move-todo');

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $todo->update(['user_id' => $validated['user_id']]);

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        Gate::authorize('delete-todo');

        $todo->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }
}
