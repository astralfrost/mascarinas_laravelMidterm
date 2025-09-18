<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    use HasFactory;

    protected $fillable = ['product_name','price'];

    public function products(){
        return $this->hasMany(Orders::class);
    }
}
