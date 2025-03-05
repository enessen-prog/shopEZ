<?php

namespace App\Entity;

use App\Repository\ListeArticleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ListeArticleRepository::class)]
class ListeArticle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'listeArticles')]
    private ?liste $liste_id = null;

    #[ORM\ManyToOne(inversedBy: 'listeArticles')]
    private ?ArticleMagasin $liste_article_magasin = null;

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
}
