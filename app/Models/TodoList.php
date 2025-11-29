<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TodoList extends Model
{
    use HasFactory;

    protected $table = 'todo_lists';

    protected $fillable = [
        'title',
        'description',
        'status',
        'position',
    ];

    /**
     * Relasi: Satu TodoList punya banyak Task
     */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'todo_list_id');
    }
}
