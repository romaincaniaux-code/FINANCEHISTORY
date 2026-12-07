<?php

namespace App\Entity;

use App\Repository\HistoriqueImportRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: HistoriqueImportRepository::class)]
#[ORM\Table(name: 'historique_imports')]
class HistoriqueImport
{
    // ! Colonne existante : id_historique_imports
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_historique_imports')]
    private ?int $id = null;

    #[ORM\Column(name: 'date_import', type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateImport = null;

    // ! Longueur 20 comme en base
    #[ORM\Column(length: 20)]
    #[Assert\NotBlank]
    private ?string $statut = null;

    #[ORM\Column(name: 'nombre_lignes')]
    #[Assert\PositiveOrZero]
    private ?int $nombreLignes = null;

    // ! Identifiant de lot unique (UK du MLD)
    #[ORM\Column(name: 'identifiant_lot', length: 100, unique: true)]
    #[Assert\NotBlank]
    private ?string $identifiantLot = null;

    public function __construct()
    {
        $this->dateImport = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateImport(): ?\DateTimeInterface
    {
        return $this->dateImport;
    }

    public function setDateImport(\DateTimeInterface $dateImport): self
    {
        $this->dateImport = $dateImport;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function getNombreLignes(): ?int
    {
        return $this->nombreLignes;
    }

    public function setNombreLignes(int $nombreLignes): self
    {
        $this->nombreLignes = $nombreLignes;
        return $this;
    }

    public function getIdentifiantLot(): ?string
    {
        return $this->identifiantLot;
    }

    public function setIdentifiantLot(string $identifiantLot): self
    {
        $this->identifiantLot = $identifiantLot;
        return $this;
    }
}