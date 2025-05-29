<?php

namespace App;

enum StatusEnum: string
{
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    case ABANDONED = 'abandoned';

    public function label(): string
    {
        return __('enums.status.' . $this->value);
    }
}
