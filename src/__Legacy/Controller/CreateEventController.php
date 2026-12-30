<?php

declare(strict_types=1);

namespace App\__Legacy\Controller;

use JetBrains\PhpStorm\NoReturn;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/event/', name: 'api_event_create', methods: ['POST'])]
final class CreateEventController extends AbstractController
{
    #[NoReturn]
    public function __invoke(Request $request): JsonResponse
    {
        die('stop');
//        $this->eventDispatcher->dispatch(new OnPublicationRequestedEvent(
//            $parameters['title'],
//            $parameters['body'],
//            $parameters['author'],
//            $parameters['categorySlug'],
//        ));
//
//        return JsonResponse::fromJsonString(
//            $request->getSession()->get('last_article_created')
//        );
    }
}
