<?php

namespace Dilios\Gcblog\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="Dilios\Gcblog\Repository\CategoryRepository")
 */
class GcblogCategoryLang
{

    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="Dilios\Gcblog\Entity\GcblogCategory", inversedBy="categoryLangs")
     * @ORM\JoinColumn(name="id_gcblog_category", referencedColumnName="id_gcblog_category", nullable=false)
     */
    private $category;

    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="PrestaShopBundle\Entity\Lang")
     * @ORM\JoinColumn(name="id_lang", referencedColumnName="id_lang", nullable=false, onDelete="CASCADE")
     */
    private $lang;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string")
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="text")
     */
    private $description;

    /**
     * @return mixed
     */
    public function getCategory()
    {
        return $this->category;
    }

    /**
     * @param mixed $category
     * @return GcblogCategoryLang
     */
    public function setCategory($category)
    {
        $this->category = $category;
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
     * @return GcblogCategoryLang
     */
    public function setLang($lang)
    {
        $this->lang = $lang;
        return $this;
    }

    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param string $name
     * @return GcblogCategoryLang
     */
    public function setName($name)
    {
        $this->name = $name;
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
     * @return GcblogCategoryLang
     */
    public function setDescription($description)
    {
        $this->description = $description;
        return $this;
    }
}
