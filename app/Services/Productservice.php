<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{

    public function create(array $data)
    {
        return Product::create([
            'name' => $data['name'],
            'price' => $data['price'],
            'stock' => $data['stock'],
        ]);
    }


    public function update(Product $product, array $data)
    {
        $product->update($data);
        return $product;
    }


    public function delete(Product $product)
    {
        return $product->delete();
    }

public function filter(array $filters)
{
    $query = Product::query();

    $query->when(isset($filters['price']), function($q) use ($filters) {
        $q->where('price', $filters['price']);
    });

    $query->when(isset($filters['min_price']), function($q) use ($filters) {
        $q->where('price', '>=', $filters['min_price']);
    });

    $query->when(isset($filters['max_price']), function($q) use ($filters) {
        $q->where('price', '<=', $filters['max_price']);
    });

    return $query->get();
}


}
