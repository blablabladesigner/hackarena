<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationCriteria extends Model
{
    use HasFactory;

    protected $table = 'evaluation_criteria';

    protected $fillable = [
        'hackathon_id',
        'name',
        'max_score',
    ];

    protected $casts = [
        'max_score' => 'integer',
    ];

    public function hackathon()
    {
        return $this->belongsTo(Hackathon::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
