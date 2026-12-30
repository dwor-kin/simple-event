<?php

namespace App\EventManagement\Application\Service;

class HashGenerator
{
    public function generate(string $creatorUuid, string $name, string $description): string
    {
        return hash('sha256', $creatorUuid . $name . $description);
    }
}
