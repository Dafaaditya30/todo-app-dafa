<?php

namespace App\Http\Controllers;

use App\Models\TodoList;
use Illuminate\Http\Request;

class TodoListController extends Controller
{
    /**
     * Menampilkan semua list.
     * (Tidak ada user_id lagi)
     */
    public function index()
    {
        $lists = TodoList::orderBy('position')->get();

        return view('todolists.index', compact('lists'));
    }

    /**
     * Menyimpan list baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|min:3|max:100',
            'description' => 'nullable|max:500',
        ]);

        TodoList::create([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => 'active',
            'position'    => TodoList::count(), // posisi baru = jumlah list
        ]);

        return back()->with('success', 'List berhasil dibuat!');
    }

    /**
     * Mengupdate list.
     */
    public function update(Request $request, TodoList $todolist)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:active,archived',
        ]);

        $todolist->update($validated);

        return redirect()->route('todolists.index')
            ->with('success', 'List berhasil diperbarui!');
    }

    /**
     * Menghapus list.
     * (Tidak perlu cek user_id lagi)
     */
    public function destroy(TodoList $todolist)
    {
        $todolist->delete();

        return redirect()->route('todolists.index')
            ->with('success', 'List berhasil dihapus!');
    }
}
