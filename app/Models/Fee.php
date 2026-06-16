<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $table = 'fees';
    public $timestamps = false;

    protected $fillable = [
        'student_id', 'amount', 'month', 'year', 'due_date', 'status', 'payment_date'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}