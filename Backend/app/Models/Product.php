<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $primaryKey = 'product_id';

    protected $fillable = [
        'name', 'description', 'price', 'stock', 'image_url', 'status',
    ];
}
