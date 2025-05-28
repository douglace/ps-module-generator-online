<?php

namespace Dilios\Gcblog\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="gcblog_category_lang")
 * @ORM\Entity(repositoryClass="Dilios\Gcblog\Repository\CategoryRepository")
 */
class CategoryLang
{

    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="Dilios\Gcblog\Entity\Category", inversedBy="CategoryLangs")
     * @ORM\JoinColumn(name="id_gcblog_category", referencedColumnName="id", nullable=false)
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
     * @ORM\Column(name="description", type="string")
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
     * @return CategoryLang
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
     * @return CategoryLang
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
     * @return CategoryLang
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
     * @return CategoryLang
     */
    public function setDescription($description)
    {
        $this->description = $description;
        return $this;
    }
}
