<?php

declare(strict_types=1);

namespace Yateo\Yatepress\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;


/**
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="Yateo\Yatepress\Repository\PressRepository")
 */
class Press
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
     * @ORM\OneToMany(targetEntity="PressLang", cascade={"persist", "remove"}, mappedBy="Press")
     */
    private $pressLangs;

    /**
     * @var bool
     *
     * @ORM\Column(name="active", type="boolean")
     */
    private $active;

    /**
     * @var int
     *
     * @ORM\Column(name="rating", type="integer")
     */
    private $rating;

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
        $this->pressLangs = new ArrayCollection();

    }



    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): Press
    {
        $this->id = $id;
        return $this;
    }


    public function getPressLangs()
    {
        return $this->pressLangs;
    }

    public function addPressLang(PressLang $pressLang): Press
    {
        $this->pressLangs[] = $pressLang;
        $pressLang->setPress($this);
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
     * @return Press
     */
    public function setActive($active)
    {
        $this->active = $active;
        return $this;
    }

    /**
     * @return int
     */
    public function getRating()
    {
        return $this->rating;
    }

    /**
     * @param int $rating
     * @return Press
     */
    public function setRating($rating)
    {
        $this->rating = $rating;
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
     * @return Press
     */
    public function setPosition($position)
    {
        $this->position = $position;
        return $this;
    }
}
