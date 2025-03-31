<?php

namespace App\Entity;

use App\Repository\AmiRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AmiRepository::class)]
class Ami
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'amis')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $id_receveur = null;

    #[ORM\ManyToOne(inversedBy: 'amis')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $id_envoyeur = null;

    #[ORM\Column]
    private ?bool $is_acceptee = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdReceveur(): ?Utilisateur
    {
        return $this->id_receveur;
    }

    public function setIdReceveur(?Utilisateur $id_receveur): static
    {
        $this->id_receveur = $id_receveur;

        return $this;
    }

    public function getIdEnvoyeur(): ?Utilisateur
    {
        return $this->id_envoyeur;
    }

    public function setIdEnvoyeur(?Utilisateur $id_envoyeur): static
    {
        $this->id_envoyeur = $id_envoyeur;

        return $this;
    }

    public function isAcceptee(): ?bool
    {
        return $this->is_acceptee;
    }

    public function setIsAcceptee(bool $is_acceptee): static
    {
        $this->is_acceptee = $is_acceptee;

        return $this;
    }
}
