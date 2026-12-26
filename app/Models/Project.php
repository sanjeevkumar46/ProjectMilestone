<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
    ];

    public function milestones()
    {
        return $this->hasMany(Milestone::class);
    }

    public function getProgressAttribute()
{
    return round($this->milestones()->avg('progress') ?? 0);
}
}