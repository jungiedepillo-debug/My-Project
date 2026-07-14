<?php

namespace src\Utilities;

class Validator
{
    public static function isPositiveNumber(float|int $value): bool
    {
        return $value >= 0;
    }

    public static function isNonEmptyString(string $value): bool
    {
        return trim($value) !== '';
    }

    public static function isValidDate(string $date, string $format = 'Y-m-d'): bool
    {
        $dt = \DateTime::createFromFormat($format, $date);
        return $dt && $dt->format($format) === $date;
    }
}
