<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GlobalVocab extends Model
{
  use HasFactory;
  protected $table = 'global-vocab';
  protected $primaryKey = 'id_word';
   protected $fillable = [
        'word',
        'type'
    ];
  public function globalEx(){
    return $this->hasMany(GlobalEx::class, 'id_word', 'id_vocab');
  }

  public function vocabularyDetail()
    {
        // 'global_vocab_id' là khóa ngoại trong bảng 'vocabulary'
        // 'id_word' là khóa chính trong bảng 'global-vocab' (Model hiện tại)
        return $this->hasOne(Vocabulary::class, 'global_vocab_id', 'id_word');
    }
}