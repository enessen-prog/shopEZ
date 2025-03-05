<?php

namespace App\Entity;

use App\Repository\CollaborateurListeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CollaborateurListeRepository::class)]
class CollaborateurListe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'collaborateurListes')]
    private ?Utilisateur $colaborateur_id = null;

    #[ORM\ManyToOne(inversedBy: 'collaborateurListes')]
    private ?liste $liste_id = null;

    #[ORM\Column(length: 255)]
    private ?string $role = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getColaborateurId(): ?Utilisateur
    {
        return $this->colaborateur_id;
    }

    public function setColaborateurId(?Utilisateur $colaborateur_id): static
    {
        $this->colaborateur_id = $colaborateur_id;

        return $this;
    }

    public function getListeId(): ?liste
    {
        return $this->liste_id;
    }

    public function setListeId(?liste $liste_id): static
    {
        $this->liste_id = $liste_id;

        return $this;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): static
    {
        $this->role = $role;

        return $this;
    }
}
