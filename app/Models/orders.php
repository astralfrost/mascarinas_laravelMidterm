<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class orders extends Model
{
     use HasFactory;

    protected $fillable = ['order_date','quantity'];

    public function orders(){
        return $this->hasMany(Products::class);
    }
}
