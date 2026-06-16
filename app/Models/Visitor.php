<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $table = 'visitors';
    public $timestamps = false;

    protected $fillable = [
        'student_id', 'visitor_name', 'relation', 'phone',
        'visit_date', 'entry_time', 'exit_time',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
