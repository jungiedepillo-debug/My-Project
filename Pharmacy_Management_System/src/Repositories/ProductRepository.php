<?php

namespace src\Repositories;

use src\Abstracts\AbstractRepository;
use src\Interfaces\ProductRepositoryInterface;
use src\Models\Product;
use src\Utilities\JsonStorage;

class ProductRepository extends AbstractRepository implements ProductRepositoryInterface
{
    public function __construct(JsonStorage $storage)
    {
        parent::__construct($storage);
    }

    public function create(Product $product): void
    {
        $products = $this->readData();
        $products[] = $product->toArray();
        $this->writeData($products);
    }

    public function getAll(): array
    {
        return $this->readData();
    }

    public function findById(int $id): ?array
    {
        return $this->findByField('id', $id);
    }

    public function update(int $id, Product $product): bool
    {
        $products = $this->readData();
        $updated = false;

        foreach ($products as $index => $item) {
            if (isset($item['id']) && $item['id'] === $id) {
                $products[$index] = $product->toArray();
                $updated = true;
                break;
            }
        }

        if ($updated) {
            $this->writeData($products);
        }

        return $updated;
    }

    public function delete(int $id): bool
    {
        $products = $this->readData();
        $filtered = array_filter($products, static fn($item) => !isset($item['id']) || $item['id'] !== $id);

        if (count($filtered) === count($products)) {
            return false;
        }

        $this->writeData(array_values($filtered));
        return true;
    }
}
