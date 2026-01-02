<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $table = 'feactures';

    protected $fillable = ['name'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'feature_product', 'feacture_id', 'product_id');
    }
}
