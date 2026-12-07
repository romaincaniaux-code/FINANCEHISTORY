<?php

namespace App\Controller;

use App\Entity\Transaction;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class AnalyseController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('/api/analyses/monthly', name: 'api_analyses_monthly', methods: ['GET'])]
    public function mensuelle(Request $request): JsonResponse
    {
        // ! Mois et année du jour par défaut
        $mois = (int) $request->query->get('mois', date('n'));
        $annee = (int) $request->query->get('annee', date('Y'));

        if ($mois < 1 || $mois > 12) {
            return new JsonResponse(['erreur' => 'Mois invalide (1 à 12)'], 400);
        }

        $transactions = $this->em->getRepository(Transaction::class)->findBy(['utilisateur' => $this->getUser()]);

        $revenus = 0;
        $depenses = 0;
        $repartition = [];

        foreach ($transactions as $t) {
            if ((int) $t->getDateTransaction()->format('n') !== $mois) {
                continue;
            }
            if ((int) $t->getDateTransaction()->format('Y') !== $annee) {
                continue;
            }

            $montant = (float) $t->getMontant();
            $nom = $t->getCategorie()->getNom();

            if ($t->getType() === 'REVENU') {
                $revenus = $revenus + $montant;
            } else {
                $depenses = $depenses + $montant;
            }

            // ! Cumul par catégorie
            if (!isset($repartition[$nom])) {
                $repartition[$nom] = ['categorie' => $nom, 'type' => $t->getType(), 'total' => 0];
            }
            $repartition[$nom]['total'] = $repartition[$nom]['total'] + $montant;
        }

        // ! Arrondi des totaux par catégorie et retour en liste simple
        $liste = [];
        foreach ($repartition as $ligne) {
            $ligne['total'] = round($ligne['total'], 2);
            $liste[] = $ligne;
        }

        return new JsonResponse([
            'mois' => $mois,
            'annee' => $annee,
            'total_revenus' => round($revenus, 2),
            'total_depenses' => round($depenses, 2),
            'solde' => round($revenus - $depenses, 2),
            'repartition_par_categorie' => $liste,
        ], 200);
    }
}