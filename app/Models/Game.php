<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model {
    protected $fillable = ['title','code','category','description','image','denominations'];
    protected $casts = ['denominations'=>'array'];
}
