<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class role_user extends Model
{
    use HasFactory;
    protected $table = 'role_user';
    protected $primaryKey = 'role_id';
}