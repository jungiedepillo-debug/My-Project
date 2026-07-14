<?php

namespace src\Services;

use src\Interfaces\ProductRepositoryInterface;
use src\Models\Product;

class ProductService
{
    private ProductRepositoryInterface $repository;

    public function __construct(ProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function add(Product $product): bool
    {
        if ($product->getPrice() < 0) {
            return false;
        }

        if ($product->getStock() < 0) {
            return false;
        }

        if ($this->repository->findById($product->getId())) {
            return false;
        }

        $this->repository->create($product);

        return true;
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function findById(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    public function update(int $id, Product $product): bool
    {
        return $this->repository->update($id, $product);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
