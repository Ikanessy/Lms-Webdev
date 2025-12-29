<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['course_id', 'title', 'content', 'order'];

    // Relasyon: Ang Lesson ay pagmamay-ari ng isang Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
