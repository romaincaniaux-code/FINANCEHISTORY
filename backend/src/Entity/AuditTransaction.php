<?php

namespace App\Entity;

use App\Repository\AuditTransactionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AuditTransactionRepository::class)]
#[ORM\Table(name: 'audit_transaction')]
class AuditTransaction
{
    // ! Colonne existante : audit_transaction_id
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'audit_transaction_id')]
    private ?int $id = null;

    // ! Simple entier : volontairement sans relation ni FK
    // ! (l'audit doit survivre à la suppression de la transaction)
    #[ORM\Column(name: 'transaction_id')]
    #[Assert\NotBlank]
    private ?int $transactionId = null;

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank]
    private ?string $action = null;

    #[ORM\Column(name: 'anciennes_valeurs', type: Types::JSON, nullable: true)]
    private ?array $anciennesValeurs = null;

    #[ORM\Column(name: 'nouvelles_valeurs', type: Types::JSON, nullable: true)]
    private ?array $nouvellesValeurs = null;

    #[ORM\Column(name: 'date_action', type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateAction = null;

    public function __construct()
    {
        $this->dateAction = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTransactionId(): ?int
    {
        return $this->transactionId;
    }

    public function setTransactionId(int $transactionId): self
    {
        $this->transactionId = $transactionId;
        return $this;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function setAction(string $action): self
    {
        $this->action = $action;
        return $this;
    }

    public function getAnciennesValeurs(): ?array
    {
        return $this->anciennesValeurs;
    }

    public function setAnciennesValeurs(?array $anciennesValeurs): self
    {
        $this->anciennesValeurs = $anciennesValeurs;
        return $this;
    }

    public function getNouvellesValeurs(): ?array
    {
        return $this->nouvellesValeurs;
    }

    public function setNouvellesValeurs(?array $nouvellesValeurs): self
    {
        $this->nouvellesValeurs = $nouvellesValeurs;
        return $this;
    }

    public function getDateAction(): ?\DateTimeInterface
    {
        return $this->dateAction;
    }

    public function setDateAction(\DateTimeInterface $dateAction): self
    {
        $this->dateAction = $dateAction;
        return $this;
    }
}