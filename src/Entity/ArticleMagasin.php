<?php

namespace App\Entity;

use App\Repository\ArticleMagasinRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArticleMagasinRepository::class)]
class ArticleMagasin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'articleMagasins')]
    private ?Article $article_id = null;

    #[ORM\ManyToOne(inversedBy: 'articleMagasins')]
    private ?Magasin $magasin_id = null;

    #[ORM\Column(length: 255)]
    private ?string $prix = null;

    /**
     * @var Collection<int, ListeArticle>
     */
    #[ORM\OneToMany(targetEntity: ListeArticle::class, mappedBy: 'liste_article_magasin')]
    private Collection $listeArticles;


    public function __construct()
    {
        $this->listeArticles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getArticleId(): ?Article
    {
        return $this->article_id;
    }

    public function setArticleId(?Article $article_id): static
    {
        $this->article_id = $article_id;

        return $this;
    }

    public function getMagasinId(): ?Magasin
    {
        return $this->magasin_id;
    }

    public function setMagasinId(?Magasin $magasin_id): static
    {
        $this->magasin_id = $magasin_id;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix(string $prix): static
    {
        $this->prix = $prix;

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
            $listeArticle->setListeArticleMagasin($this);
        }

        return $this;
    }

    public function removeListeArticle(ListeArticle $listeArticle): static
    {
        if ($this->listeArticles->removeElement($listeArticle)) {
            // set the owning side to null (unless already changed)
            if ($listeArticle->getListeArticleMagasin() === $this) {
                $listeArticle->setListeArticleMagasin(null);
            }
        }

        return $this;
    }


}
