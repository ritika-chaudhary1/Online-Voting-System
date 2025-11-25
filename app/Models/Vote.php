<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = ['voter_id', 'position_id', 'candidate_id'];


    //for voter

    public function voter(){
        return $this->belongsTo(Voter::class);
    }

    //for candidate
    public function candidate(){
        return $this->belongsTo(candidate::class);
    }

    //for position
    public function position(){
        return $this->belongsTo(Position::class);
    }
}
