<?php

namespace src\Abstracts;

abstract class AbstractService
{
    protected function validateRequiredFields(array $data, array $requiredFields): void
    {
        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $data) || $data[$field] === '') {
                throw new \InvalidArgumentException(sprintf('Field "%s" is required.', $field));
            }
        }
    }
}
