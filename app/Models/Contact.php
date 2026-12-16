<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'organization',
        'category',
        'contact_person',
        'email',
        'phone',
        'address',
        'description'
    ];
}
