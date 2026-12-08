<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Transaction;
use App\Security\Voter\TransactionVoter;
use App\Service\AuditService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class TransactionController extends AbstractController
{
    private EntityManagerInterface $em;
    private AuditService $audit;

    public function __construct(EntityManagerInterface $em, AuditService $audit)
    {
        $this->em = $em;
        $this->audit = $audit;
    }

    private function versTableau(Transaction $t): array
    {
        return [
            'id' => $t->getId(),
            'montant' => $t->getMontant(),
            'type' => $t->getType(),
            'date' => $t->getDateTransaction()->format('Y-m-d'),
            'description' => $t->getDescription(),
            'categorie_id' => $t->getCategorie()->getId(),
            'categorie' => $t->getCategorie()->getNom(),
        ];
    }

    private function verifier(array $data): ?string
    {
        if (!isset($data['montant']) || !is_numeric($data['montant']) || $data['montant'] <= 0) {
            return 'Le montant doit être un nombre positif';
        }
        if (!isset($data['type']) || ($data['type'] !== 'REVENU' && $data['type'] !== 'DEPENSE')) {
            return 'Type invalide (REVENU ou DEPENSE)';
        }
        if (!isset($data['categorie_id']) || !isset($data['date'])) {
            return 'categorie_id et date sont obligatoires';
        }
        if (strtotime($data['date']) === false) {
            return 'Date invalide';
        }
        $categorie = $this->em->getRepository(Categorie::class)->find($data['categorie_id']);
        if ($categorie === null) {
            return 'Catégorie inexistante';
        }
        $proprietaire = $categorie->getUtilisateur();
        if ($proprietaire !== null && $proprietaire->getId() !== $this->getUser()->getId()) {
            return 'Catégorie inexistante';
        }
        if ($categorie->getType() !== $data['type']) {
            return 'Catégorie incompatible avec le type de la transaction';
        }
        return null;
    }

    #[Route('/api/transactions', name: 'api_transactions_liste', methods: ['GET'])]
    public function liste(Request $request): JsonResponse
    {
        if ($this->getUser() === null) {
            return new JsonResponse(['erreur' => 'Non authentifié'], 401);
        }
        $mois = $request->query->get('mois');
        $annee = $request->query->get('annee');
        $categorieId = $request->query->get('categorie');
        $type = $request->query->get('type');

        $transactions = $this->em->getRepository(Transaction::class)->findBy(['utilisateur' => $this->getUser()]);
        $resultat = [];
        foreach ($transactions as $t) {
            if ($mois !== null && $t->getDateTransaction()->format('n') != $mois) {
                continue;
            }
            if ($annee !== null && $t->getDateTransaction()->format('Y') != $annee) {
                continue;
            }
            if ($categorieId !== null && $t->getCategorie()->getId() != $categorieId) {
                continue;
            }
            if ($type !== null && $t->getType() !== $type) {
                continue;
            }
            $resultat[] = $this->versTableau($t);
        }
        return new JsonResponse($resultat, 200);
    }

    #[Route('/api/transactions', name: 'api_transactions_creer', methods: ['POST'])]
    public function creer(Request $request): JsonResponse
    {
        if ($this->getUser() === null) {
            return new JsonResponse(['erreur' => 'Non authentifié'], 401);
        }
        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) {
            return new JsonResponse(['erreur' => 'JSON invalide'], 400);
        }
        $erreur = $this->verifier($data);
        if ($erreur !== null) {
            return new JsonResponse(['erreur' => $erreur], 400);
        }

        $t = new Transaction();
        $t->setMontant((string) $data['montant']);
        $t->setType($data['type']);
        $t->setDateTransaction(new \DateTime($data['date']));
        $t->setDescription($data['description'] ?? null);
        $t->setCategorie($this->em->getRepository(Categorie::class)->find($data['categorie_id']));
        $t->setUtilisateur($this->getUser());

        $this->em->persist($t);
        $this->em->flush();

        $this->audit->enregistrer($t->getId(), 'CREATION', null, $this->versTableau($t));

        return new JsonResponse($this->versTableau($t), 201);
    }

    #[Route('/api/transactions/{id}', name: 'api_transactions_modifier', methods: ['PUT'])]
    public function modifier(int $id, Request $request): JsonResponse
    {
        if ($this->getUser() === null) {
            return new JsonResponse(['erreur' => 'Non authentifié'], 401);
        }
        $t = $this->em->getRepository(Transaction::class)->find($id);
        if ($t === null) {
            return new JsonResponse(['erreur' => 'Transaction introuvable'], 404);
        }
        $this->denyAccessUnlessGranted(TransactionVoter::EDIT, $t);

        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) {
            return new JsonResponse(['erreur' => 'JSON invalide'], 400);
        }
        $erreur = $this->verifier($data);
        if ($erreur !== null) {
            return new JsonResponse(['erreur' => $erreur], 400);
        }

        $avant = $this->versTableau($t);
        $t->setMontant((string) $data['montant']);
        $t->setType($data['type']);
        $t->setDateTransaction(new \DateTime($data['date']));
        $t->setDescription($data['description'] ?? null);
        $t->setCategorie($this->em->getRepository(Categorie::class)->find($data['categorie_id']));
        $t->setUpdatedAt(new \DateTime());

        $this->em->flush();

        $this->audit->enregistrer($id, 'MODIFICATION', $avant, $this->versTableau($t));

        return new JsonResponse($this->versTableau($t), 200);
    }

    #[Route('/api/transactions/{id}', name: 'api_transactions_supprimer', methods: ['DELETE'])]
    public function supprimer(int $id): JsonResponse
    {
        if ($this->getUser() === null) {
            return new JsonResponse(['erreur' => 'Non authentifié'], 401);
        }
        $t = $this->em->getRepository(Transaction::class)->find($id);
        if ($t === null) {
            return new JsonResponse(['erreur' => 'Transaction introuvable'], 404);
        }
        $this->denyAccessUnlessGranted(TransactionVoter::DELETE, $t);

        $avant = $this->versTableau($t);
        $this->em->remove($t);
        $this->em->flush();

        $this->audit->enregistrer($id, 'SUPPRESSION', $avant, null);

        return new JsonResponse(['message' => 'Transaction supprimée'], 200);
    }
}
