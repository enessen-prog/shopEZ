<?php

namespace App\Entity;

use App\Repository\ListeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ListeRepository::class)]
class Liste
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $date_creation = null;

    /**
     * @var Collection<int, ListeArticle>
     */
    #[ORM\OneToMany(targetEntity: ListeArticle::class, mappedBy: 'liste_id')]
    private Collection $listeArticles;

    /**
     * @var Collection<int, CollaborateurListe>
     */
    #[ORM\OneToMany(targetEntity: CollaborateurListe::class, mappedBy: 'liste_id')]
    private Collection $collaborateurListes;

    public function __construct()
    {
        $this->listeArticles = new ArrayCollection();
        $this->collaborateurListes = new ArrayCollection();
        $this->date_creation = new \DateTime();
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

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->date_creation;
    }

    public function setDateCreation(\DateTimeInterface $date_creation): static
    {
        $this->date_creation = $date_creation;

        return $this;
    }

    /**
     * @return Collection<int, ListeArticle>
     */
    public function getListeArticles(): Collection
    {
        return $this->listeArticles;
    }


    public function addListeArticle(ListeArticle $listeArticle): static
    {
        if (!$this->listeArticles->contains($listeArticle)) {
            $this->listeArticles->add($listeArticle);
            $listeArticle->setListeId($this);
        }

        return $this;
    }

    public function removeListeArticle(ListeArticle $listeArticle): static
    {
        if ($this->listeArticles->removeElement($listeArticle)) {
            // set the owning side to null (unless already changed)
            if ($listeArticle->getListeId() === $this) {
                $listeArticle->setListeId(null);
            }
        }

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
            $collaborateurListe->setListeId($this);
        }

        return $this;
    }

    public function removeCollaborateurListe(CollaborateurListe $collaborateurListe): static
    {
        if ($this->collaborateurListes->removeElement($collaborateurListe)) {
            // set the owning side to null (unless already changed)
            if ($collaborateurListe->getListeId() === $this) {
                $collaborateurListe->setListeId(null);
            }
        }

        return $this;
    }
}
