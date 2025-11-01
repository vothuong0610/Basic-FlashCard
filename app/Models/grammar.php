<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class grammar extends Model
{
    use HasFactory;
    protected $table = 'grammar';
    protected $primaryKey = 'grammar_id';

    public function studySet(){
        return $this->belongsTo(StudySet::class, 'set_id', 'set_id');
    }
}