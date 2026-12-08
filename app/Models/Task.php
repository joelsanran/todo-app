<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'priority', 'completed'];

    protected function casts(): array
    {
        return ['completed' => 'boolean'];
    }
}