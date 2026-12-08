<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $table = 'questions';

    protected $fillable = [
        'level_number',
        'category',
        'question_type',
        'difficulty',
        'subjek',
        'predikat',
        'objek',
        'keterangan',
        'reading_passage',
        'question_text',
        'option_json',
        'correct_answer',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'level_number' => 'integer',
            'option_json' => 'array',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}