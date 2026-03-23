<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Task;
use App\Models\User;

class Project extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'project_name',
        'description',
        'start_date',
        'end_date',
        'status',
        'created_by',
    ];

    /**
     * Relationship: A project has many tasks.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Relationship: A project belongs to a creator (user).
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Accessor: Calculate project progress as a percentage based on tasks.
     */
    public function getProgressAttribute()
    {
        $tasks = $this->tasks;

        if ($tasks->count() === 0) {
            return 0;
        }

        $completed = $tasks->where('status', 'Completed')->count();

        return (int) round(($completed / $tasks->count()) * 100);
    }
public function issues()
{
    return $this->hasMany(Issue::class);
}
}