<?php

declare(strict_types=1);

namespace App\EventManagement\Infrastructure\Controller\Api;

use App\EventManagement\Application\Message\CreateEventCommand;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('create', name: 'api_event_create', methods: ['POST'])]
#[IsGranted('ROLE_ORGANIZER')]
final class CreateEventController extends AbstractController
{
    public function __construct(private readonly MessageBusInterface $messageBus)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset(
            $data['creator'],
            $data['name'],
            $data['description'],
            $data['start'],
            $data['end'],
            $data['available_places'],
            $data['limited']
        )) {
            return new JsonResponse(['error' => 'Invalid data'], 400);
        }

        // Tworzenie komendy
        $command = new CreateEventCommand(
            $data['creator'],
            $data['name'],
            $data['description'],
            new \DateTime($data['start']),
            new \DateTime($data['end']),
            (int) $data['available_places'],
            (bool) $data['limited']
        );

        try {
            $this->messageBus->dispatch($command);
            return new JsonResponse(['status' => 'Event creation queued'], 202);
        } catch (ExceptionInterface $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 400);
        }
    }
}
