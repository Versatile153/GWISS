<?php

namespace App\Support;

class PasswordGenerator
{
    /**
     * Generate a friendly but strong password.
     * Format: Word + Word + 4 digits + symbol  (e.g. "TigerLamp2024!")
     */
    public static function make(int $length = 12): string
    {
        $words = [
            'Tiger', 'Eagle', 'Falcon', 'Lion', 'Panther', 'Cobra',
            'Lamp', 'Star', 'Moon', 'Sun', 'River', 'Ocean',
            'Gold', 'Silver', 'Crown', 'Shield', 'Arrow', 'Bridge',
        ];

        $w1 = $words[array_rand($words)];
        $w2 = $words[array_rand($words)];
        $num = random_int(1000, 9999);
        $sym = ['!', '@', '#', '$', '*'][array_rand(['!', '@', '#', '$', '*'])];

        return $w1 . $w2 . $num . $sym;
    }
}