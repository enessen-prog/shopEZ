<?php

namespace App\Entity;

use App\Repository\ListeArticleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ListeArticleRepository::class)]
class  ListeArticle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'listeArticles')]
    private ?Liste $liste_id = null;

    #[ORM\ManyToOne(inversedBy: 'listeArticles')]
    private ?ArticleMagasin $liste_article_magasin = null;

    #[ORM\Column]
    private ?int $quantite = 1;

    #[ORM\Column]
    private ?bool $achete = false;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getListeArticleMagasin(): ?ArticleMagasin
    {
        return $this->liste_article_magasin;
    }

    public function setListeArticleMagasin(?ArticleMagasin $liste_article_magasin): static
    {
        $this->liste_article_magasin = $liste_article_magasin;

        return $this;
    }

    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }

    public function isAchete(): ?bool
    {
        return $this->achete;
    }

    public function setAchete(bool $achete): static
    {
        $this->achete = $achete;

        return $this;
    }
}
