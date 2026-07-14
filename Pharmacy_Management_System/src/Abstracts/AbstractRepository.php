<?php

namespace src\Abstracts;

use src\Utilities\JsonStorage;

abstract class AbstractRepository
{
    protected JsonStorage $storage;

    public function __construct(JsonStorage $storage)
    {
        $this->storage = $storage;
    }

    protected function readData(): array
    {
        return $this->storage->read();
    }

    protected function writeData(array $data): void
    {
        $this->storage->write($data);
    }

    protected function findByField(string $field, mixed $value): ?array
    {
        foreach ($this->readData() as $item) {
            if (isset($item[$field]) && $item[$field] === $value) {
                return $item;
            }
        }

        return null;
    }
}
