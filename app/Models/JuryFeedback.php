<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JuryFeedback extends Model
{
    use HasFactory;

    protected $table = 'jury_feedbacks';

    protected $fillable = [
        'submission_id',
        'jury_user_id',
        'comment',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function jury()
    {
        return $this->belongsTo(User::class, 'jury_user_id');
    }
}
