<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstructorRating extends Model
{
    protected $table = 'instructor_ratings';
    
    protected $fillable = [
        'instructor_id', 'training_id', 'score', 'rated_date', 'comment'
    ];
    
    protected $casts = [
        'rated_date' => 'date',
    ];
    
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }
    
    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }
}