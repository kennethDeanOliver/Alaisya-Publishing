<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manuscript extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'title',
        'category',
        'message',
        'manuscript',
        'cover'
    ];
}
