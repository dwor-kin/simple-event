<?php

declare(strict_types=1);

namespace App\EventManagement\Infrastructure\Controller\Api;

use App\EventManagement\Application\Message\RegisterUserToEventCommand;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('register', name: 'api_register_to_event', methods: ['POST'])]
#[IsGranted('ROLE_PARTICIPANT')]
final class RegisterUserToEventController extends AbstractController
{
    public function __construct(private readonly MessageBusInterface $messageBus)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['userUuid'], $data['eventUuid'])) {
            return new JsonResponse(['error' => 'Invalid data'], 400);
        }

        // Tworzenie komendy
        $command = new RegisterUserToEventCommand(
            $data['userUuid'],
            $data['eventUuid'],
        );

        try {
            $this->messageBus->dispatch($command);
            return new JsonResponse(['status' => 'Registered to event'], 202);
        } catch (ExceptionInterface $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 400);
        }
    }
}
