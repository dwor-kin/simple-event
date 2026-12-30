<?php

namespace App\EventManagement\Domain\Dictionary;

class EventRegistryStatus
{
    public const REGISTERED = 1;
    public const WAITING = 0;
    public const CANCELLED = 2;
}
