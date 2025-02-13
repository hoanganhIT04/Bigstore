<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name', 'sort', 'description', 'qty', 'sort', 'category_id',
        'price', 'sale_off', 'social_link', 'discount'
    ];

    /**
     * Model method relationship 1-1 to category table
     * 
     * @param none
     * @return relationship
     */
    public function category() {
        return $this->hasOne('App\Models\Category', 'id', 'category_id');
    }

    /**
     * Model method relationship 1-n to image table
     * 
     * @param none
     * @return relationship
     */
    public function images() {
        return $this->hasMany('App\Models\ProductImage', 'product_id', 'id');
    }
}
