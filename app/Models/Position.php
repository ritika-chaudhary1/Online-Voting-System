<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;


    protected $fillable = ['name', 'description'];


    //for candidates
    public function candidates(){
        return $this->hasMany(Candidate::class);
    }

    //for votes
    public function votes(){
        return $this->hasMany(Vote::class);
    }
}
