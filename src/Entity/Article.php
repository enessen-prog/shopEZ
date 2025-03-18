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

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $image_url = null;

    /**
     * @var Collection<int, ArticleMagasin>
     */
    #[ORM\OneToMany(targetEntity: ArticleMagasin::class, mappedBy: 'article_id')]
    private Collection $articleMagasins;

    /**
     * @var Collection<int, Categorie>
     */
    #[ORM\ManyToMany(targetEntity: Categorie::class, inversedBy: 'articles')]
    #[ORM\JoinTable(name: 'categorie_article')]
    private Collection $categories;

    public function __construct()
    {
        $this->articleMagasins = new ArrayCollection();
        $this->categories = new ArrayCollection();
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
            $articleMagasin->setArticleId($this);
        }

        return $this;
    }

    public function removeArticleMagasin(ArticleMagasin $articleMagasin): static
    {
        if ($this->articleMagasins->removeElement($articleMagasin)) {
            // set the owning side to null (unless already changed)
            if ($articleMagasin->getArticleId() === $this) {
                $articleMagasin->setArticleId(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Categorie>
     */
    public function getCategories(): Collection
    {
        return $this->categories;
    }

    public function addCategory(Categorie $category): static
    {
        if (!$this->categories->contains($category)) {
            $this->categories->add($category);
            $category->addArticle($this);
        }

        return $this;
    }

    public function removeCategory(Categorie $category): static
    {
        if ($this->categories->removeElement($category)) {
            $category->removeArticle($this);
        }

        return $this;
    }
}
