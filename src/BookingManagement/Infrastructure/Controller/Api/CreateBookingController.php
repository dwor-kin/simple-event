<?php

declare(strict_types=1);

namespace App\BookingManagement\Infrastructure\Controller\Api;

use App\BookingManagement\Application\Message\CreateBookingCommand;
use App\Shared\Security\AuthenticatedUser;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('', name: 'api_booking_create', methods: ['POST'])]
#[IsGranted('ROLE_PARTICIPANT')]
final class CreateBookingController extends AbstractController
{
    public function __construct(private readonly MessageBusInterface $messageBus)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof AuthenticatedUser) {
            throw $this->createAccessDeniedException();
        }

        $data = json_decode($request->getContent(), true);
        $eventId = is_array($data) ? ($data['eventId'] ?? null) : null;

        if (!is_string($eventId) || !Uuid::isValid($eventId)) {
            return new JsonResponse(['error' => 'Field "eventId" must be a UUID'], 400);
        }

        $userId = strtolower($user->getUuid());
        $eventId = strtolower($eventId);
        // A user has one booking per event, so the same pair always gets the same id.
        $bookingId = Uuid::uuid5(Uuid::NAMESPACE_URL, sprintf('booking:%s:%s', $userId, $eventId))->toString();

        $this->messageBus->dispatch(new CreateBookingCommand($bookingId, $userId, $eventId));

        return new JsonResponse(['bookingId' => $bookingId], 202);
    }
}
