<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'remarks',
        'type',
        'status',
        'task_date',
    ];

    // Many-to-Many with Ponds
    public function ponds()
    {
        return $this->belongsToMany(Pond::class, 'task_pond', 'task_id', 'pond_id');
    }
    
    

    // Many-to-Many with Workers (Users)
    public function workers()
    {
        return $this->belongsToMany(User::class, 'task_worker', 'task_id', 'worker_id');
    }
}
