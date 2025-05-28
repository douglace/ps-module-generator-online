<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;


/**
 * @ORM\Table(name="gcblog_article")
 * @ORM\Entity(repositoryClass="Dilios\Gcblog\Repository\ArticleRepository")
 */
class Article
{
    /**
     * @var int
     *
     * @ORM\Id
     * @ORM\Column(name="id", type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @ORM\OneToMany(targetEntity="ArticleLang", cascade={"persist", "remove"}, mappedBy="Article")
     */
    private $articleLangs;

    /**
     * @var bool
     *
     * @ORM\Column(name="active", type="boolean")
     */
    private $active;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->articleLangs = new ArrayCollection();

    }



    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): Article
    {
        $this->id = $id;
        return $this;
    }


    public function getArticleLangs()
    {
        return $this->articleLangs;
    }

    public function addArticleLang(ArticleLang $articleLang): Article
    {
        $this->articleLangs[] = $articleLang;
        $articleLang->setArticle($this);
        return $this;
    }

    /**
     * @return bool
     */
    public function getActive()
    {
        return $this->active;
    }

    /**
     * @param bool $active
     * @return Article
     */
    public function setActive($active)
    {
        $this->active = $active;
        return $this;
    }
}
