<?php

declare(strict_types=1);

namespace App\EventManagement\Domain\Dictionary;

enum ParticipantRole: string
{
    case Participant = 'participant';
    case Host = 'host';
}
