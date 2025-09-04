<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'catagory', // consider correcting this to 'category'
        'quantity',
        'Price',
        'discount_price',
       
    ];
}
