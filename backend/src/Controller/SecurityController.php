<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class SecurityController extends AbstractController
{
    // ! La requête est interceptée par json_login, ce code ne sert qu'à renvoyer la réponse
    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function login(): JsonResponse
    {
        $user = $this->getUser();
        if ($user === null) {
            return new JsonResponse(['erreur' => 'Identifiants invalides'], 401);
        }
        return new JsonResponse(['email' => $user->getUserIdentifier()], 200);
    }
}