<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vocabulary extends Model
{
    use HasFactory;
    protected $table = 'vocabulary';
    protected $primaryKey = 'vocab_id';

    public function studySet(){
        return $this->belongsTo(StudySet::class, 'set_id', 'set_id');
    }
    public function globalVocab()
    {
    return $this->belongsTo(GlobalVocab::class, 'global_vocab_id', 'id_word');
    }
}