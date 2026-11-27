<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'status', 'task_date'];

    public function scopeToday($query)
    {
        return $query->whereDate('task_date', today());
    }
}