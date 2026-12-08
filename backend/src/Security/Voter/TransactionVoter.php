<?php

namespace App\Security\Voter;

use App\Entity\Transaction;
use App\Entity\Utilisateur;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class TransactionVoter extends Voter
{
    public const VIEW = 'VIEW';
    public const EDIT = 'EDIT';
    public const DELETE = 'DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        if (!in_array($attribute, [self::VIEW, self::EDIT, self::DELETE], true)) {
            return false;
        }

        return $subject instanceof Transaction;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();
        if (!$user instanceof Utilisateur) {
            return false;
        }

        /** @var Transaction $transaction */
        $transaction = $subject;
        $owner = $transaction->getUtilisateur();

        if ($owner === null || $user->getId() === null || $owner->getId() === null) {
            return false;
        }

        if ($owner->getId() === $user->getId()) {
            return true;
        }

        return false;
    }
}
