<?php

namespace App\Entity;

use App\Repository\MagasinRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MagasinRepository::class)]
class Magasin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /**
     * @var Collection<int, ArticleMagasin>
     */
    #[ORM\OneToMany(targetEntity: ArticleMagasin::class, mappedBy: 'magasin_id')]
    private Collection $articleMagasins;

    public function __construct()
    {
        $this->articleMagasins = new ArrayCollection();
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

    /**
     * @return Collection<int, ArticleMagasin>
     */
    public function getArticleMagasins(): Collection
    {
        return $this->articleMagasins;
    }

    public function addArticleMagasin(ArticleMagasin $articleMagasin): static
    {
        if (!$this->articleMagasins->contains($articleMagasin)) {
            $this->articleMagasins->add($articleMagasin);
            $articleMagasin->setMagasinId($this);
        }

        return $this;
    }

    public function removeArticleMagasin(ArticleMagasin $articleMagasin): static
    {
        if ($this->articleMagasins->removeElement($articleMagasin)) {
            // set the owning side to null (unless already changed)
            if ($articleMagasin->getMagasinId() === $this) {
                $articleMagasin->setMagasinId(null);
            }
        }

        return $this;
    }
}
