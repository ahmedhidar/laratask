<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

 use HasFactory;

    protected $fillable = ['name', 'price', 'stock'];


    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['price'] ?? null, fn($q, $price) => $q->where('price', $price))
            ->when($filters['min_price'] ?? null, fn($q, $min) => $q->where('price', '>=', $min))
            ->when($filters['max_price'] ?? null, fn($q, $max) => $q->where('price', '<=', $max));
    }

}
