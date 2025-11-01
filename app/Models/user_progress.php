<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class user_progress extends Model
{
    use HasFactory;
    protected $table = 'user_progress';
    protected $primaryKey = 'progress_id';

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function studySet(){
        return $this->belongsTo(StudySet::class, 'set_id', 'set_id');
    }
}