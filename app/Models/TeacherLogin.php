<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class TeacherLogin extends Authenticatable
{
    protected $table = 'teacherlogins';
    protected $fillable = ['username', 'password', 'school', 'status'];
    protected $hidden = ['password'];
}