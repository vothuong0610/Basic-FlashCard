<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class exercises extends Model
{
    use HasFactory;
    protected $table = 'exercises';
    protected $primaryKey = 'exercise_id';

     public function studySet(){
        return $this->belongsTo(StudySet::class, 'set_id', 'set_id');
    }
}