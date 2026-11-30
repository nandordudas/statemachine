<?php

declare(strict_types=1);

namespace Dudas\StateMachine\Exception;

use DomainException;

final class UnknownEventException extends DomainException implements StateMachineException
{
    public const string MESSAGE = 'Event "%s" is not defined.';

    final public function __construct(
        public readonly string $event,
    ) {
        parent::__construct(sprintf(self::MESSAGE, $event));
    }

    public static function named(string $event): self
    {
        return new self($event);
    }
}
