<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuleProgress extends Model
{
    protected $table = 'module_progresses';
    protected $fillable = [
        'user_id',
        'course_module_id',
        'completed_at',
    ];

    protected $dates = [
        'completed_at',
    ];

    public function module()
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
