<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;


/**
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="Dilios\Gcblog\Repository\ArticleRepository")
 */
class GcblogArticle
{
    /**
     * @var int
     *
     * @ORM\Id
     * @ORM\Column(name="id_gcblog_article", type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @ORM\OneToMany(targetEntity="GcblogArticleLang", cascade={"persist", "remove"}, mappedBy="article")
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

    public function setId(int $id): GcblogArticle
    {
        $this->id = $id;
        return $this;
    }


    public function getArticleLangs()
    {
        return $this->articleLangs;
    }

    public function addArticleLang(GcblogArticleLang $articleLang): GcblogArticle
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
     * @return GcblogArticle
     */
    public function setActive($active)
    {
        $this->active = $active;
        return $this;
    }
}
