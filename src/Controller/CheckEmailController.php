<?php

namespace App\Controller;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;


/**
 * Envoyer côté client une réponse JSON indiquant si l'email existe déjà dans la base de données.
*/
class CheckEmailController extends AbstractController
{
    #[Route('/api/check-email', methods: ['POST'])]
    public function __invoke(Request $request, UserRepository $users): JsonResponse
    {
        $email = $request->toArray()['email'] ?? '';

        // Vérifier si l'email existe déjà dans la base de données
        return $this->json(['exists' => $users->findOneBy(['email' => $email]) !== null]);
    }
}