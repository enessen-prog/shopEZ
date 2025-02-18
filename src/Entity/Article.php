<?php

namespace App\Entity;

use App\Repository\ArticleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArticleRepository::class)]
class Article
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $image_url = null;

    /**
     * @var Collection<int, Categorie>
     */
    #[ORM\ManyToMany(targetEntity: Categorie::class, inversedBy: 'articles')]
    private Collection $categorie_id;

    /**
     * @var Collection<int, Magasin>
     */
    #[ORM\ManyToMany(targetEntity: Magasin::class, inversedBy: 'articles')]
    private Collection $id_magasin;

    /**
     * @var Collection<int, Liste>
     */
    #[ORM\ManyToMany(targetEntity: Liste::class, mappedBy: 'article_id')]
    private Collection $listes;

    public function __construct()
    {
        $this->categorie_id = new ArrayCollection();
        $this->id_magasin = new ArrayCollection();
        $this->listes = new ArrayCollection();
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

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getImageUrl(): ?string
    {
        return $this->image_url;
    }

    public function setImageUrl(string $image_url): static
    {
        $this->image_url = $image_url;

        return $this;
    }

    /**
     * @return Collection<int, Categorie>
     */
    public function getCategorieId(): Collection
    {
        return $this->categorie_id;
    }

    public function addCategorieId(Categorie $categorieId): static
    {
        if (!$this->categorie_id->contains($categorieId)) {
            $this->categorie_id->add($categorieId);
        }

        return $this;
    }

    public function removeCategorieId(Categorie $categorieId): static
    {
        $this->categorie_id->removeElement($categorieId);

        return $this;
    }

    /**
     * @return Collection<int, Magasin>
     */
    public function getIdMagasin(): Collection
    {
        return $this->id_magasin;
    }

    public function addIdMagasin(Magasin $idMagasin): static
    {
        if (!$this->id_magasin->contains($idMagasin)) {
            $this->id_magasin->add($idMagasin);
        }

        return $this;
    }

    public function removeIdMagasin(Magasin $idMagasin): static
    {
        $this->id_magasin->removeElement($idMagasin);

        return $this;
    }

    /**
     * @return Collection<int, Liste>
     */
    public function getListes(): Collection
    {
        return $this->listes;
    }

    public function addListe(Liste $liste): static
    {
        if (!$this->listes->contains($liste)) {
            $this->listes->add($liste);
            $liste->addArticleId($this);
        }

        return $this;
    }

    public function removeListe(Liste $liste): static
    {
        if ($this->listes->removeElement($liste)) {
            $liste->removeArticleId($this);
        }

        return $this;
    }
}
