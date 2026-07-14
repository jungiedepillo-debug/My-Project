<?php

namespace src\Interfaces;

use src\Models\Product;

interface ProductRepositoryInterface
{
    public function create(Product $product): void;

    public function getAll(): array;

    public function findById(int $id): ?array;

    public function update(int $id, Product $product): bool;

    public function delete(int $id): bool;
}
