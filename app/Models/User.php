<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Model lain
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Course;           // <-- tambahin ini kalau nanti kita pakai model Course
use App\Models\MentoringSession; // kalau belum ada, bisa dihapus dulu
use App\Models\MentorSchedule;   // kalau belum ada, bisa dihapus dulu

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN   = 'admin';
    public const ROLE_STUDENT = 'student';
    public const ROLE_MENTOR  = 'mentor';

    /**
     * Fields yang bisa diisi mass assignment
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',

        // field profil
        'phone',
        'headline',
        'bio',

        // lokasi
        'city',
        'province',
    ];

    /**
     * Disembunyikan pada serialisasi
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    //------------------------
    // ROLE HELPERS
    //------------------------

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function isMentor(): bool
    {
        return $this->role === self::ROLE_MENTOR;
    }

    //------------------------
    // RELATIONSHIPS – MENTORING & JOB
    //------------------------

    public function mentoringSessionsAsStudent()
    {
        return $this->hasMany(MentoringSession::class, 'student_id');
    }

    public function mentoringSessionsAsMentor()
    {
        return $this->hasMany(MentoringSession::class, 'mentor_id');
    }

    public function mentorSchedules()
    {
        return $this->hasMany(MentorSchedule::class, 'mentor_id');
    }

    public function jobsPosted()
    {
        return $this->hasMany(Job::class, 'posted_by');
    }

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class, 'student_id');
    }

    //------------------------
    // RELATIONSHIPS – COURSES
    //------------------------

    /**
     * Courses yang diikuti user (sebagai student).
     * Nanti pakai pivot table misal: course_user.
     */
    public function coursesEnrolled()
    {
        return $this->belongsToMany(Course::class, 'course_user', 'user_id', 'course_id')
            ->withTimestamps();
        // kalau nanti di pivot ada kolom status/progress:
        // ->withPivot('status', 'progress');
    }

    /**
     * Courses yang diajar user (kalau role = mentor).
     * Di tabel courses nanti akan ada kolom mentor_id.
     */
    public function coursesTaught()
    {
        return $this->hasMany(Course::class, 'mentor_id');
    }

    public function isActive(): bool
{
    return $this->status === 'active';
}

public function moduleProgresses()
{
    return $this->hasMany(ModuleProgress::class);
}

    
}
