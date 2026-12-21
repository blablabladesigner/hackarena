<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'hackathon_id',
        'team_id',
        'started_at',
        'submitted_at',
        'repository_url',
        'archive_file_path',
        'team_comment',
    ];

    protected $casts = [
        'started_at'   => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function hackathon()
    {
        return $this->belongsTo(Hackathon::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    public function juryFeedback()
    {
        return $this->hasOne(JuryFeedback::class);
    }

    public function totalScore()
    {
        return $this->scores()->sum('points');
    }
}
