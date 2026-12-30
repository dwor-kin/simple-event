<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Messenger;

use App\Shared\IntegrationEvent\BookingRequested;
use App\Shared\IntegrationEvent\SeatRejected;
use App\Shared\IntegrationEvent\SeatReserved;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Exception\MessageDecodingFailedException;
use Symfony\Component\Messenger\Transport\Serialization\SerializerInterface;

/**
 * JSON, with a stable message name in the "type" header instead of a PHP class name,
 * so that a service without these classes can read and publish the messages.
 */
final readonly class IntegrationEventSerializer implements SerializerInterface
{
    private const TYPES = [
        BookingRequested::class => 'booking.requested',
        SeatReserved::class => 'seat.reserved',
        SeatRejected::class => 'seat.rejected',
    ];

    public function __construct(
        #[Autowire(service: 'messenger.transport.symfony_serializer')]
        private SerializerInterface $serializer,
    ) {
    }

    /**
     * @return array{body: string, headers?: array<string, string>}
     */
    public function encode(Envelope $envelope): array
    {
        $encoded = $this->serializer->encode($envelope);
        $class = $envelope->getMessage()::class;
        $headers = $encoded['headers'] ?? [];

        if (!isset(self::TYPES[$class])) {
            throw new \LogicException(sprintf('"%s" is not a known integration event.', $class));
        }

        $headers['type'] = self::TYPES[$class];
        $encoded['headers'] = $headers;

        return $encoded;
    }

    /**
     * @param array{body: string, headers?: array<string, string>} $encodedEnvelope
     */
    public function decode(array $encodedEnvelope): Envelope
    {
        $headers = $encodedEnvelope['headers'] ?? [];
        $class = array_search($headers['type'] ?? null, self::TYPES, true);

        if ($class === false) {
            throw new MessageDecodingFailedException('Unknown integration event type.');
        }

        $headers['type'] = $class;
        $encodedEnvelope['headers'] = $headers;

        return $this->serializer->decode($encodedEnvelope);
    }
}
