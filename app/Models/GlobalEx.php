<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GlobalEx extends Model
{
  use HasFactory;
  protected $table = 'global-ex';
  public function globalVocab()
    {
        return $this->belongsTo(GlobalVocab::class, 'id_word', 'id_word'); 
    }
}