<?php

declare(strict_types=1);

namespace App\__Legacy\Message;

class EventMessage
{
    private string $name;
    private array $data;

    public function __construct(string $name, array $data)
    {
        $this->name = $name;
        $this->data = $data;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getData(): array
    {
        return $this->data;
    }
}
