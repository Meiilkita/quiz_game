<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'score',
        'total_questions',
        'correct_answers',
        'time_spent',
        'answers'
    ];

    protected $casts = [
        'answers' => 'array',
        'score' => 'integer',
        'correct_answers' => 'integer',
        'time_spent' => 'integer'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getAccuracyAttribute()
    {
        if ($this->total_questions === 0) return 0;
        return round(($this->correct_answers / $this->total_questions) * 100, 2);
    }

    public function getAverageTimeAttribute()
    {
        if ($this->total_questions === 0) return 0;
        return round($this->time_spent / $this->total_questions, 2);
    }
}