<?php

namespace src\Enum;

use src\Helper\EnumHelper;

enum ExperienceEnum: string
{
    use EnumHelper;

    case FP0  = '0';
    case FP1H = '0.125';
    case FP1Q = '0.25';
    case FP1D = '0.5';
    case FP1  = '1';
    case FP2  = '2';
    case FP3  = '3';
    case FP4  = '4';
    case FP5  = '5';
    case FP6  = '6';
    case FP8  = '8';
    case FP9  = '9';
    case FP10 = '10';
    case FP14 = '14';
    case FP16 = '16';
    case FP17 = '17';

    public static function fromFactor(float $factor): ?self
    {
        // Normalise le float sur 3 décimales
        $value = number_format($factor, 3, '.', '');
        // Supprime les zéros inutiles
        $value = rtrim(rtrim($value, '0'), '.');
        return self::tryFrom($value);
    }

    public function xp(): string
    {
        return match ($this) {
            self::FP0 => '0 ou 10',
            self::FP1H => '25',
            self::FP1Q => '50',
            self::FP1D => '100',
            self::FP1 => '200',
            self::FP2 => '450',
            self::FP3 => '700',
            self::FP4 => '1 100',
            self::FP5 => '1 800',
            self::FP6  => '2 300',
            self::FP8  => '3 900',
            self::FP9  => '5 000',
            self::FP10 => '5 900',
            self::FP14 => '11 500',
            self::FP16 => '15 000',
            self::FP17 => '18 000',
        };
    }
}
