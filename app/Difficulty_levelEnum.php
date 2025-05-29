<?php

namespace App;

class Difficulty_levelEnum
{
    public const BEGINNER = 'beginner';
    public const INTERMEDIATE = 'intermediate';
    public const ADVANCED = 'advanced';

    public static function cases(): array
    {
        return [
            self::BEGINNER => 'Débutant',
            self::INTERMEDIATE => 'Intermédiaire',
            self::ADVANCED => 'Avancé'
        ];
    }

    public static function getLabel($value): string
    {
        $cases = self::cases();
        return array_key_exists($value, $cases) ? $cases[$value] : $value;
    }
}
