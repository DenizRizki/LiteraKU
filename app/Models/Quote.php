<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'title',
        'novel_source',
        'content',
        'image', // ✅ tambahkan kolom image
    ];

    // --- RELATIONS ---
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
