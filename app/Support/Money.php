<?php

namespace App\Support;

class Money
{
    /**
     * Whole rubles with a thin group separator: 1 250 000 ₽.
     */
    public static function format(mixed $amount): string
    {
        return number_format(is_numeric($amount) ? (int) $amount : 0, 0, ',', ' ').' ₽';
    }
}
