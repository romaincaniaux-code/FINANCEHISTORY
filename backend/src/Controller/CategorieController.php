<?php

namespace App\Controller;

use App\Entity\Categorie;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class CategorieController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    // ! Transforme une catégorie en tableau pour le JSON
    private function versTableau(Categorie $c): array
    {
        return [
            'id' => $c->getId(),
            'nom' => $c->getNom(),
            'type' => $c->getType(),
            'globale' => $c->getUtilisateur() === null,
        ];
    }

    #[Route('/api/categories', name: 'api_categories_liste', methods: ['GET'])]
    public function liste(): JsonResponse
    {
        $repo = $this->em->getRepository(Categorie::class);

        // ! Catégories globales (sans utilisateur) + catégories de l'utilisateur connecté
        $globales = $repo->findBy(['utilisateur' => null]);
        $perso = $repo->findBy(['utilisateur' => $this->getUser()]);

        $resultat = [];
        foreach ($globales as $c) {
            $resultat[] = $this->versTableau($c);
        }
        foreach ($perso as $c) {
            $resultat[] = $this->versTableau($c);
        }

        return new JsonResponse($resultat, 200);
    }

    #[Route('/api/categories', name: 'api_categories_creer', methods: ['POST'])]
    public function creer(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) {
            return new JsonResponse(['erreur' => 'JSON invalide'], 400);
        }

        if (!isset($data['nom']) || trim($data['nom']) === '') {
            return new JsonResponse(['erreur' => 'Le nom est obligatoire'], 400);
        }
        if (!isset($data['type']) || ($data['type'] !== 'REVENU' && $data['type'] !== 'DEPENSE')) {
            return new JsonResponse(['erreur' => 'Type invalide (REVENU ou DEPENSE)'], 400);
        }

        $c = new Categorie();
        $c->setNom(trim($data['nom']));
        $c->setType($data['type']);
        $c->setUtilisateur($this->getUser());

        $this->em->persist($c);
        $this->em->flush();

        return new JsonResponse($this->versTableau($c), 201);
    }
}