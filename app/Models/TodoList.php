<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TodoList extends Model
{
    /** @use HasFactory<\Database\Factories\TodoListFactory> */
    use HasFactory;

    protected $fillable = [
        "todo",
        "keterangan",
        "done",
        "category_id",
        "user_id",
    ];

    public function category()
    {
        return $this->belongsTo(TodoCategory::class, 'todo_category_id');
    }
}
