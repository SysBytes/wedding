<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invited extends Model
{
    use HasFactory;
    protected $primaryKey = "invited_id";
    protected $fillable = ['invited', 'qty', 'confirmed', 'status'];
        
}
