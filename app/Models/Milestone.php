<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Project;

class Milestone extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'title',
        'description',
        'start_date',
        'due_date',
        'status',
        'progress',
    ];

    // Milestone belongs to a Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Milestone is assigned to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}