<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class friends extends Model
{
    use HasFactory;
    protected $table = 'friends';
    protected $primaryKey = 'friend_id';

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function friendUser(){
        return $this->belongsTo(User::class, 'friend_user_id', 'user_id');
    }
}