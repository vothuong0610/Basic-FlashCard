<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class users extends Model
{
    use HasFactory;
    protected $table = 'users';
    protected $primaryKey = 'user_id';

     // Quan hệ bạn bè
    public function friends(){
        return $this->hasMany(Friend::class, 'user_id', 'user_id');
    }

    // Bộ học
    public function studySets(){
        return $this->hasMany(StudySet::class, 'user_id', 'user_id');
    }

    // Tiến trình học
    public function progress(){
        return $this->hasMany(UserProgress::class, 'user_id', 'user_id');
    }

    // Quyền vai trò
    public function roles(){
        return $this->belongsToMany(Role::class, 'role_user', 'user_id', 'role_id');
    }
}