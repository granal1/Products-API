<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'price', 'category_id', 'in_stock', 'rating'])]
final class Product extends Model
{   
    /**
     * Get the category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
