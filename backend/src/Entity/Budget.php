<?php

namespace App\Entity;

use App\Repository\BudgetRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: BudgetRepository::class)]
#[ORM\Table(name: 'budget')]
// ! Unicité (utilisateur, catégorie, mois, année) avec les colonnes existantes
#[ORM\UniqueConstraint(name: 'uniq_budget', columns: ['id_utilisateur', 'id_categorie', 'mois', 'annee'])]
class Budget
{
    // ! Colonne existante : id_budget
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_budget')]
    private ?int $id = null;

    // ! Colonne existante : id_utilisateur
    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'budgets')]
    #[ORM\JoinColumn(name: 'id_utilisateur', referencedColumnName: 'id_utilisateur', nullable: false)]
    private ?Utilisateur $utilisateur = null;

    // ! Colonne existante : id_categorie
    #[ORM\ManyToOne(targetEntity: Categorie::class, inversedBy: 'budgets')]
    #[ORM\JoinColumn(name: 'id_categorie', referencedColumnName: 'id_categorie', nullable: false)]
    private ?Categorie $categorie = null;

    // ! Doctrine n'a pas de tinyint : smallint utilisé
    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotBlank]
    #[Assert\Range(min: 1, max: 12)]
    private ?int $mois = null;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotBlank]
    private ?int $annee = null;

    // ! Précision 12 comme en base
    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?string $plafond = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): self
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): self
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getMois(): ?int
    {
        return $this->mois;
    }

    public function setMois(int $mois): self
    {
        $this->mois = $mois;
        return $this;
    }

    public function getAnnee(): ?int
    {
        return $this->annee;
    }

    public function setAnnee(int $annee): self
    {
        $this->annee = $annee;
        return $this;
    }

    public function getPlafond(): ?string
    {
        return $this->plafond;
    }

    public function setPlafond(string $plafond): self
    {
        $this->plafond = $plafond;
        return $this;
    }
}