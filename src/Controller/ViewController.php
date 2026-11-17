<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ViewController extends AbstractController
{
    #[Route('api//view', name: 'app_view', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Api Fonctionnelle',
            'path' => 'src/Controller/ViewController.php',
        ]);
    }
}
