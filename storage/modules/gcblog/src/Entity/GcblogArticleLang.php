<?php

namespace Dilios\Gcblog\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="Dilios\Gcblog\Repository\ArticleRepository")
 */
class GcblogArticleLang
{

    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="Dilios\Gcblog\Entity\GcblogArticle", inversedBy="articleLangs")
     * @ORM\JoinColumn(name="id_gcblog_article", referencedColumnName="id_gcblog_article", nullable=false)
     */
    private $article;

    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="PrestaShopBundle\Entity\Lang")
     * @ORM\JoinColumn(name="id_lang", referencedColumnName="id_lang", nullable=false, onDelete="CASCADE")
     */
    private $lang;

    /**
     * @var string
     *
     * @ORM\Column(name="title", type="string")
     */
    private $title;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="text")
     */
    private $description;

    /**
     * @var string
     *
     * @ORM\Column(name="description_short", type="text")
     */
    private $description_short;

    /**
     * @return mixed
     */
    public function getArticle()
    {
        return $this->article;
    }

    /**
     * @param mixed $article
     * @return GcblogArticleLang
     */
    public function setArticle($article)
    {
        $this->article = $article;
        return $this;
    }


    /**
     * @return mixed
     */
    public function getLang()
    {
        return $this->lang;
    }

    /**
     * @param mixed $lang
     * @return GcblogArticleLang
     */
    public function setLang($lang)
    {
        $this->lang = $lang;
        return $this;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param string $title
     * @return GcblogArticleLang
     */
    public function setTitle($title)
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param string $description
     * @return GcblogArticleLang
     */
    public function setDescription($description)
    {
        $this->description = $description;
        return $this;
    }

    /**
     * @return string
     */
    public function getDescription_short()
    {
        return $this->description_short;
    }

    /**
     * @param string $description_short
     * @return GcblogArticleLang
     */
    public function setDescription_short($description_short)
    {
        $this->description_short = $description_short;
        return $this;
    }
}
