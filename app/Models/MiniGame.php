<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MiniGame extends Model
{
    protected $fillable = ['user_id', 'reward'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
