<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'solution_id',
        'reviewer_id',
        'comment',
        'status',
        'admin_note',
    ];

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    // 🔗 ke solution
    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }
}
