<?php

namespace App\Controller;

use App\Entity\Budget;
use App\Entity\Categorie;
use App\Entity\Transaction;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class BudgetController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    // ! Calcule le total des dépenses d'une catégorie pour un mois et une année
    private function calculerConsomme(Categorie $categorie, int $mois, int $annee): float
    {
        $transactions = $this->em->getRepository(Transaction::class)->findBy([
            'utilisateur' => $this->getUser(),
            'categorie' => $categorie,
        ]);

        $total = 0;
        foreach ($transactions as $t) {
            if ($t->getType() !== 'DEPENSE') {
                continue;
            }
            if ((int) $t->getDateTransaction()->format('n') !== $mois) {
                continue;
            }
            if ((int) $t->getDateTransaction()->format('Y') !== $annee) {
                continue;
            }
            $total = $total + (float) $t->getMontant();
        }
        return $total;
    }

    // ! Transforme un budget en tableau avec consommé et alerte
    private function versTableau(Budget $b): array
    {
        $plafond = (float) $b->getPlafond();
        $consomme = $this->calculerConsomme($b->getCategorie(), $b->getMois(), $b->getAnnee());

        return [
            'id' => $b->getId(),
            'categorie_id' => $b->getCategorie()->getId(),
            'categorie' => $b->getCategorie()->getNom(),
            'mois' => $b->getMois(),
            'annee' => $b->getAnnee(),
            'plafond' => $plafond,
            'consomme' => round($consomme, 2),
            'reste' => round($plafond - $consomme, 2),
            // ! Alerte si les dépenses dépassent le plafond
            'alerte_depassement' => $consomme > $plafond,
        ];
    }

    #[Route('/api/budgets', name: 'api_budgets_liste', methods: ['GET'])]
    public function liste(Request $request): JsonResponse
    {
        $mois = $request->query->get('mois');
        $annee = $request->query->get('annee');

        $budgets = $this->em->getRepository(Budget::class)->findBy(['utilisateur' => $this->getUser()]);
        $resultat = [];

        foreach ($budgets as $b) {
            if ($mois !== null && $b->getMois() != $mois) {
                continue;
            }
            if ($annee !== null && $b->getAnnee() != $annee) {
                continue;
            }
            $resultat[] = $this->versTableau($b);
        }

        return new JsonResponse($resultat, 200);
    }

    #[Route('/api/budgets', name: 'api_budgets_creer', methods: ['POST'])]
    public function creer(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) {
            return new JsonResponse(['erreur' => 'JSON invalide'], 400);
        }

        if (!isset($data['plafond']) || !is_numeric($data['plafond']) || $data['plafond'] <= 0) {
            return new JsonResponse(['erreur' => 'Le plafond doit être un nombre positif'], 400);
        }
        if (!isset($data['mois']) || $data['mois'] < 1 || $data['mois'] > 12) {
            return new JsonResponse(['erreur' => 'Mois invalide (1 à 12)'], 400);
        }
        if (!isset($data['annee']) || !isset($data['categorie_id'])) {
            return new JsonResponse(['erreur' => 'annee et categorie_id sont obligatoires'], 400);
        }

        $categorie = $this->em->getRepository(Categorie::class)->find($data['categorie_id']);
        if ($categorie === null) {
            return new JsonResponse(['erreur' => 'Catégorie inexistante'], 400);
        }

        // ! La catégorie doit être globale ou appartenir à l'utilisateur
        $proprietaire = $categorie->getUtilisateur();
        if ($proprietaire !== null && $proprietaire->getId() !== $this->getUser()->getId()) {
            return new JsonResponse(['erreur' => 'Catégorie inexistante'], 400);
        }

        // ! Un budget ne concerne que des dépenses
        if ($categorie->getType() !== 'DEPENSE') {
            return new JsonResponse(['erreur' => 'Un budget doit porter sur une catégorie DEPENSE'], 400);
        }

        // ! Unicité utilisateur + catégorie + mois + année
        $existant = $this->em->getRepository(Budget::class)->findOneBy([
            'utilisateur' => $this->getUser(),
            'categorie' => $categorie,
            'mois' => (int) $data['mois'],
            'annee' => (int) $data['annee'],
        ]);
        if ($existant !== null) {
            return new JsonResponse(['erreur' => 'Un budget existe déjà pour cette catégorie et cette période'], 400);
        }

        $b = new Budget();
        $b->setUtilisateur($this->getUser());
        $b->setCategorie($categorie);
        $b->setMois((int) $data['mois']);
        $b->setAnnee((int) $data['annee']);
        $b->setPlafond((string) $data['plafond']);

        $this->em->persist($b);
        $this->em->flush();

        return new JsonResponse($this->versTableau($b), 201);
    }
}