<?php

namespace App\Support;

class ResultPinGenerator
{
    public static function make(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // no 0/O/1/I
        $raw = '';
        for ($i = 0; $i < 12; $i++) {
            $raw .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        return implode('-', str_split($raw, 4));
    }

    public static function serial(int $year, int $n): string
    {
        return sprintf('GWISS-%d-%06d', $year, $n);
    }
}