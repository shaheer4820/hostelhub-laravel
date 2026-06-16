<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'rooms';
    public $timestamps = false;

    protected $fillable = [
        'room_number', 'floor', 'capacity', 'occupied', 'rent', 'status'
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'room_id');
    }
}