<?php
declare(strict_types=1);

function validate_required(string $v): bool
{
    return trim($v) !== '';
}

function validate_email(string $v): bool
{
    // preg_match returns 1 if the pattern matches
    return preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/D', $v) === 1;
}

function validate_length(string $v, int $min, int $max): bool
{
    $len = mb_strlen($v);
    return $len >= $min && $len <= $max;
}

