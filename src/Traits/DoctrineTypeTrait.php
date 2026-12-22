<?php

declare(strict_types=1);

namespace ControlBit\DoctrineUtils\Traits;


trait DoctrineTypeTrait
{
    public function getName(): string
    {
        return static::NAME;
    }
}
