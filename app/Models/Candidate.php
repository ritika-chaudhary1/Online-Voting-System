<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'position_id',
        'symbol',
        'manifesto',
        'photo',
    ];

    //for user
    public function user(){
        return $this->belongsTo(User::class);
    }

    //for position
    public function position(){
        return $this->belongsTo(Position::class);
    }


    //for votes
    public function votes(){
        return $this->hasMany(Vote::class);
    }
}
