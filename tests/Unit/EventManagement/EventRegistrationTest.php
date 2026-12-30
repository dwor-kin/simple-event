<?php

declare(strict_types=1);

namespace App\Tests\Unit\EventManagement;

use App\EventManagement\Domain\Dictionary\ParticipantRole;
use App\EventManagement\Domain\Entity\Event;
use App\EventManagement\Domain\Exception\NoSeatsAvailable;
use PHPUnit\Framework\TestCase;

final class EventRegistrationTest extends TestCase
{
    public function testParticipantTakesSeatAndGivesItBack(): void
    {
        $event = $this->event(1, 1);

        $event->registerUser('a');
        self::assertSame(0, $event->getAvailablePlaces());

        $event->unregisterUser('a');
        self::assertSame(1, $event->getAvailablePlaces());
    }

    public function testFullEventRefusesParticipant(): void
    {
        $event = $this->event(1, 0);

        $this->expectException(NoSeatsAvailable::class);

        $event->registerUser('a');
    }

    public function testHostDoesNotTakeSeat(): void
    {
        $event = $this->event(1, 0);

        $event->registerUser('a', ParticipantRole::Host);
        self::assertTrue($event->isUserRegistered('a'));

        $event->unregisterUser('a');
        self::assertSame(0, $event->getAvailablePlaces());
    }

    public function testUnlimitedEventHasNoSeatCheck(): void
    {
        $event = $this->event(0, 0);

        $event->registerUser('a');

        self::assertCount(1, $event->getRegistrations());
    }

    private function event(int $limited, int $places): Event
    {
        $event = new Event('11111111-1111-4111-8111-111111111111');
        $event->setLimited($limited);
        $event->setAvailablePlaces($places);

        return $event;
    }
}
