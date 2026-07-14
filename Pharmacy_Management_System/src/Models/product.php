<?php

namespace src\Models;

class Product
{
    private int $id;
    private string $name;
    private float $price;
    private int $stock;
    private string $expiration;

    public function __construct(
        int $id,
        string $name,
        float $price,
        int $stock,
        string $expiration
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->stock = $stock;
        $this->expiration = $expiration;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getExpiration(): string
    {
        return $this->expiration;
    }

    public function toArray(): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "price" => $this->price,
            "stock" => $this->stock,
            "expiration" => $this->expiration,
        ];
    }
}
