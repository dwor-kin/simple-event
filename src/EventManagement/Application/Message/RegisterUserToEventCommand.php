<?php

namespace App\EventManagement\Application\Message;

readonly final class RegisterUserToEventCommand
{
    public function __construct(private string $userUuid, private string $eventUuid)
    {
    }

    public function getUserUuid(): string
    {
        return $this->userUuid;
    }

    public function getEventUuid(): string
    {
        return $this->eventUuid;
    }
}
