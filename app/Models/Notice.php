<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $table = 'notices';
    public $timestamps = false;

    protected $fillable = [
        'title', 'content', 'posted_by', 'created_at',
    ];
}
