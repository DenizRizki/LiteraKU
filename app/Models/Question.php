<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote_id',
        'question_text',
        'points_value',
    ];

    /**
     * Relasi ke Quote (banyak pertanyaan milik satu quote)
     */
    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }

    /**
     * Relasi ke Submissions (banyak jawaban user terhadap satu pertanyaan)
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class, 'question_id');
    }
}
