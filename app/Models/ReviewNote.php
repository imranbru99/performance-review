<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewNote extends Model
{
    protected $table = 'review_notes';

    protected $fillable = ['person', 'period', 'rating', 'ask'];

    protected $casts = [];
}
