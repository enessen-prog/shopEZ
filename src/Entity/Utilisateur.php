<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $pseudo = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $mot_de_passe = null;

    /**
     * @var Collection<int, CollaborateurListe>
     */
    #[ORM\OneToMany(targetEntity: CollaborateurListe::class, mappedBy: 'colaborateur_id')]
    private Collection $collaborateurListes;

    public function __construct()
    {
        $this->collaborateurListes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getPseudo(): ?string
    {
        return $this->pseudo;
    }

    public function setPseudo(string $pseudo): static
    {
        $this->pseudo = $pseudo;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getMotDePasse(): ?string
    {
        return $this->mot_de_passe;
    }

    public function setMotDePasse(string $mot_de_passe): static
    {
        $this->mot_de_passe = $mot_de_passe;

        return $this;
    }

    /**
     * @return Collection<int, CollaborateurListe>
     */
    public function getCollaborateurListes(): Collection
    {
        return $this->collaborateurListes;
    }

    public function addCollaborateurListe(CollaborateurListe $collaborateurListe): static
    {
        if (!$this->collaborateurListes->contains($collaborateurListe)) {
            $this->collaborateurListes->add($collaborateurListe);
            $collaborateurListe->setColaborateurId($this);
        }

        return $this;
    }

    public function removeCollaborateurListe(CollaborateurListe $collaborateurListe): static
    {
        if ($this->collaborateurListes->removeElement($collaborateurListe)) {
            // set the owning side to null (unless already changed)
            if ($collaborateurListe->getColaborateurId() === $this) {
                $collaborateurListe->setColaborateurId(null);
            }
        }

        return $this;
    }
}
