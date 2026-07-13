<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use App\DTO\ProductDTO;

class ProductService
{
    public function __construct(
        protected ProductRepository $repository
    ) {}

    public function getAll()
    {
        return $this->repository->all();
    }

    public function create(ProductDTO $dto)
    {
        return $this->repository->create($dto);
    }

    public function findById($id)
    {
        return $this->repository->findById($id);
    }

    public function update($id, ProductDTO $dto)
    {
        return $this->repository->update($id, $dto);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}