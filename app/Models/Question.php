<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
        'points',
        'time_limit'
    ];

    protected $casts = [
        'points' => 'integer',
        'time_limit' => 'integer'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function isCorrect($answer)
    {
        return $this->correct_answer === $answer;
    }

    public function getOptionsAttribute()
    {
        return [
            'a' => $this->option_a,
            'b' => $this->option_b,
            'c' => $this->option_c,
            'd' => $this->option_d
        ];
    }
}