<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voter extends Model
{
    use HasFactory;

     protected $fillable = [
        'user_id',
        'student_id',
        'class',
        'section',
        'is_voted', 
    ];

    //for user

    public function user(){
        return $this->belongsTo(User::class);
    }


    //for votes
    public function votes(){
        return $this->hasMany(Vote::class);
    }
}
