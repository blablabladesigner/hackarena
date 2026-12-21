<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'full_name',
        'group_or_organization',
        'team_id',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'jury_user_id');
    }

    public function scores()
    {
        return $this->hasMany(Score::class, 'jury_user_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isJury()
    {
        return $this->role === 'jury';
    }

    public function isParticipant()
    {
        return $this->role === 'participant';
    }

    public function hasTeam()
    {
        return $this->team_id !== null && $this->team()->exists();
    }
}
