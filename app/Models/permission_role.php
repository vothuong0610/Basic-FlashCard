<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class permission_role extends Model
{
    use HasFactory;
    protected $table = 'permission_role';
    protected $primaryKey = 'permission_id';
}