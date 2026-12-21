<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'jury_user_id',
        'criterion_id',
        'points',
    ];

    protected $casts = [
        'points' => 'integer',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function jury()
    {
        return $this->belongsTo(User::class, 'jury_user_id');
    }

    public function criterion()
    {
        return $this->belongsTo(EvaluationCriteria::class);
    }
}
