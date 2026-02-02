<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Responses extends Model
{
    protected $fillable = [
        'aspirasi_id',
        'user_id',
        'feedback',
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
}
