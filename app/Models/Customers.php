<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customers extends Model
{
    protected $table = 'Customers';

    protected $fillable = ['name', 'email', 'username', 'password'];
    protected $hidden = ['password'];
}
