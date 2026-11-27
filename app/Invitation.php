<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    use HasFactory;
    protected $primaryKey = "invitation_id";
    protected $fillable = ['code', 'invited_1', 'invited_2', 'invited_3', 'invited_4', 'invited_5'];

    public function invited_first(){
        return $this->belongsTo(Invited::class,'invited_1', 'invited_id');
    }

    public function invited_second(){
        return $this->belongsTo(Invited::class,'invited_2', 'invited_id');
    }

    public function invited_third(){
        return $this->belongsTo(Invited::class,'invited_3', 'invited_id');
    }

    public function invited_fourth(){
        return $this->belongsTo(Invited::class,'invited_4', 'invited_id');
    }

    public function invited_fifth(){
        return $this->belongsTo(Invited::class,'invited_5', 'invited_id');
    }
}
