<?php

namespace App\Http\Controllers;

use App\Models\TodoList;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Menampilkan semua task dalam list.
     */
    public function index(TodoList $todolist)
    {
        $tasks = $todolist->tasks()
            ->orderBy('status')
            ->orderBy('position')
            ->get();

        return view('tasks.index', compact('tasks', 'todolist'));
    }

    /**
     * Menyimpan task baru.
     */
    public function store(Request $request, TodoList $todolist)
    {
        $data = $request->validate([
            'title'       => 'required|min:3|max:100',
            'description' => 'nullable|max:500',
            'priority'    => 'required|in:low,medium,high',
            'deadline'    => 'nullable|date',
        ]);

        $data['todo_list_id'] = $todolist->id;
        $data['status'] = 'todo';
        $data['position'] = $todolist->tasks()->count();

        Task::create($data);

        return back()->with('success', 'Tugas berhasil dibuat!');
    }

    /**
     * Mengupdate task.
     */
    public function update(Request $request, TodoList $todolist, Task $task)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:todo,in_progress,done',
            'priority'    => 'required|in:low,medium,high',
            'deadline'    => 'nullable|date',
        ]);

        $task->update($data);

        return redirect()->route('todolists.tasks.index', $todolist->id)
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Reorder satu task (drag 1 item).
     */
    public function reorder(Request $request, TodoList $todolist, Task $task)
    {
        $data = $request->validate([
            'status'   => 'required|in:todo,in_progress,done',
            'position' => 'required|integer|min:0',
        ]);

        $task->update($data);

        return response()->json(['success' => true]);
    }

    /**
     * Reorder massal drag & drop (semua item dalam kolom).
     */
    public function reorderStatus(Request $request, TodoList $todolist)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id'       => 'required|exists:tasks,id',
            'order.*.status'   => 'required|in:todo,in_progress,done',
            'order.*.position' => 'required|integer',
        ]);

        foreach ($request->order as $taskData) {
            Task::where('id', $taskData['id'])
                ->where('todo_list_id', $todolist->id)
                ->update([
                    'status'   => $taskData['status'],
                    'position' => $taskData['position'],
                ]);
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Menghapus task.
     */
    public function destroy(TodoList $todolist, Task $task)
    {
        $task->delete();

        return back()->with('success', 'Tugas berhasil dihapus!');
    }

    /**
     * Memindahkan status (untuk dialog / dropdown).
     */
    public function moveStatus(Request $request, $listId, $taskId)
    {
        $task = Task::findOrFail($taskId);
        $task->status = $request->status;
        $task->save();

        return back();
    }
    
}
