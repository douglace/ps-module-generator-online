<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;


/**
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="Dilios\Gcblog\Repository\CategoryRepository")
 */
class GcblogCategory
{
    /**
     * @var int
     *
     * @ORM\Id
     * @ORM\Column(name="id_gcblog_category", type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @ORM\OneToMany(targetEntity="GcblogCategoryLang", cascade={"persist", "remove"}, mappedBy="category")
     */
    private $categoryLangs;

    /**
     * @var bool
     *
     * @ORM\Column(name="active", type="boolean")
     */
    private $active;

    /**
     * @var int
     *
     * @ORM\Column(name="position", type="integer")
     */
    private $position;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->categoryLangs = new ArrayCollection();

    }



    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): GcblogCategory
    {
        $this->id = $id;
        return $this;
    }


    public function getCategoryLangs()
    {
        return $this->categoryLangs;
    }

    public function addCategoryLang(GcblogCategoryLang $categoryLang): GcblogCategory
    {
        $this->categoryLangs[] = $categoryLang;
        $categoryLang->setCategory($this);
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
     * @return GcblogCategory
     */
    public function setActive($active)
    {
        $this->active = $active;
        return $this;
    }

    /**
     * @return int
     */
    public function getPosition()
    {
        return $this->position;
    }

    /**
     * @param int $position
     * @return GcblogCategory
     */
    public function setPosition($position)
    {
        $this->position = $position;
        return $this;
    }
}
