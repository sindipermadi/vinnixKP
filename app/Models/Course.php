<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'mentor_id',
        'thumbnail',
        'status',
    ];

    // Mentor yang mengajar course ini
    public function mentor()
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    // Mahasiswa yang ter‑enrol di course ini
    public function students()
    {
        return $this->belongsToMany(User::class, 'course_user', 'course_id', 'user_id')
            ->withTimestamps()
            ->withPivot('status');
    }

    public function modules()
{
    return $this->hasMany(CourseModule::class)->orderBy('position');
}

}
