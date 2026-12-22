<?php
declare(strict_types=1);

namespace ControlBit\DoctrineUtils\Exception;

final class NotImplementsException extends \RuntimeException
{
    public function __construct(object $object, string $interface)
    {
        parent::__construct(
            \sprintf('Object of class "%s" does not implement "%s"', $object::class, $interface)
        );
    }
}