<?php

namespace App;

enum Difficulty_levelEnum: string
{
    case Beginner = 'beginnner';
    case Intermediate = 'intermediate';
    case Advanced = 'advanced';

    public function label(): string
    {
        return __('enums.status.' . $this->value);
    }
}
