<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hackathon extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'task_md',
        'start_time',
        'end_time',
        'max_team_size',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    public function criteria()
    {
        return $this->hasMany(EvaluationCriteria::class)->orderBy('id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['registration_open', 'in_progress', 'evaluating']);
    }
}
