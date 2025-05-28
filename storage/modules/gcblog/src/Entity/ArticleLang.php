<?php

namespace Dilios\Gcblog\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="gcblog_article_lang")
 * @ORM\Entity(repositoryClass="Dilios\Gcblog\Repository\ArticleRepository")
 */
class ArticleLang
{

    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="Dilios\Gcblog\Entity\Article", inversedBy="ArticleLangs")
     * @ORM\JoinColumn(name="id_gcblog_article", referencedColumnName="id", nullable=false)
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
     * @return mixed
     */
    public function getArticle()
    {
        return $this->article;
    }

    /**
     * @param mixed $article
     * @return ArticleLang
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
     * @return ArticleLang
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
     * @return ArticleLang
     */
    public function setTitle($title)
    {
        $this->title = $title;
        return $this;
    }
}
