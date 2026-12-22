<?php

declare(strict_types=1);

namespace ControlBit\DoctrineUtils\Traits;

trait TimestampTrait // @phpstan-ignore trait.unused
{
    use CreatableTimestampTrait;
    use UpdatableTimestampTrait;
}
