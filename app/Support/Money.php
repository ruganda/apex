<?php

namespace App\Support;

class Money
{
    public static function format(int|float|null $amount): string
    {
        return number_format((float) $amount, 0, '.', ',');
    }

    /** 61400000 → "61.4M" */
    public static function short(int|float|null $amount): string
    {
        $a = (float) $amount;
        if (abs($a) >= 1_000_000_000) {
            return number_format($a / 1_000_000_000, 2).'B';
        }
        if (abs($a) >= 1_000_000) {
            return number_format($a / 1_000_000, 1).'M';
        }
        if (abs($a) >= 1_000) {
            return number_format($a / 1_000, 0).'K';
        }

        return number_format($a, 0);
    }
}
