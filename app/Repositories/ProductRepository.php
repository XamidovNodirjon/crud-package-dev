<?php

namespace App\Repositories;

use App\Models\Product;
use App\DTO\ProductDTO;

class ProductRepository
{
    public function create(ProductDTO $dto)
    {
        return Product::create((array) $dto);
    }

    public function findOrFail(int $id)
    {
        return Product::findOrFail($id);
    }

    public function update(int $id, ProductDTO $dto)
    {
        $model = $this->findOrFail($id);
        $model->update(array_filter((array) $dto, fn($val) => !is_null($val)));
        return $model;
    }

    public function delete(int $id)
    {
        return $this->findOrFail($id)->delete();
    }
}