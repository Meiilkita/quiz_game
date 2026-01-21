<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'total_score',
        'games_played'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function gameResults()
    {
        return $this->hasMany(GameResult::class);
    }

    public function getRankAttribute()
    {
        $users = User::orderBy('total_score', 'desc')->get();
        return $users->search(function($user) {
            return $user->id === $this->id;
        }) + 1;
    }
}