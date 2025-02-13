<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductIncome extends Model
{
    use HasFactory;

    protected $table = 'product_income';

    protected $fillable = [
        'product_id', 'date', 'qty', 'cost', 'percent'
    ];
}
