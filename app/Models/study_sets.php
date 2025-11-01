<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class study_sets extends Model
{
    use HasFactory;
    protected $table = 'study_sets';
    protected $primaryKey = 'set_id';

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function vocabulary(){
        return $this->hasMany(Vocabulary::class, 'set_id', 'set_id');
    }

    public function grammar(){
        return $this->hasMany(Grammar::class, 'set_id', 'set_id');
    }

    public function exercises(){
        return $this->hasMany(Exercise::class, 'set_id', 'set_id');
    }

    public function progress(){
        return $this->hasMany(UserProgress::class, 'set_id', 'set_id');
    }
}