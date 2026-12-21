<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'invite_code',
        'captain_id',
        'is_disqualified',
    ];

    protected $casts = [
        'is_disqualified' => 'boolean',
    ];

    public function members()
    {
        return $this->hasMany(User::class, 'team_id');
    }

    public function captain()
    {
        return $this->belongsTo(User::class, 'captain_id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function memberCount()
    {
        return $this->members()->count();
    }
}
