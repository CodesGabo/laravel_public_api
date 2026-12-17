<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function products()
    {
        return $this->hasMany(Product::class); // Fazendo a relação dizendo que uma categoria pode ter Vários Produtos.
    }
}
