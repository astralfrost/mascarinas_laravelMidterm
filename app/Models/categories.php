<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categories extends Model
{
    use HasFactory;

    protected $fillable = ['product_name','price'];

    public function category(){
        return $this->hasMany(Products::class);
    }
}
