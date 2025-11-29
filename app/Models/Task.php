<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = 'tasks';

    protected $fillable = [
        'todo_list_id',
        'title',
        'description',
        'status',
        'priority',
        'deadline',
        'position',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    /**
     * Relasi ke TodoList (1 Task milik 1 TodoList)
     */
    public function todoList()
    {
        return $this->belongsTo(TodoList::class);
    }
}
