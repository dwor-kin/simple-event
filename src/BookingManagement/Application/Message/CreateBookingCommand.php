<?php

namespace App\BookingManagement\Application\Message;

readonly class CreateBookingCommand
{
    public function __construct(
        private string $user,
        private string $event
    ) {}

    public function getUser(): string
    {
        return $this->user;
    }

    public function getEvent(): string
    {
        return $this->event;
    }
}
