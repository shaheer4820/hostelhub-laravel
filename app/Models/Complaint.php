<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $table = 'complaints';
    public $timestamps = false;

    protected $fillable = [
        'student_id', 'title', 'description', 'status', 'admin_reply', 'created_at'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}