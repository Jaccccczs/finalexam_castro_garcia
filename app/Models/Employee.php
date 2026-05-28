<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $key = "id";
    protected $fillable = [
        'id',
        'fname',
        'mname',
        'lname',
        'address',
        'dob',
        'contact',
    ];
}
