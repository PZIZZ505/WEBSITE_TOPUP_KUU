<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Game extends Model {
    protected $fillable = ['code','title','description','denominations'];
    protected $casts = ['denominations'=>'array'];
}