<?php

namespace Yateo\Yatepress\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="Yateo\Yatepress\Repository\PressRepository")
 */
class PressLang
{

    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="Yateo\Yatepress\Entity\Press", inversedBy="PressLangs")
     * @ORM\JoinColumn(name="id_press", referencedColumnName="id", nullable=false)
     */
    private $press;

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
     * @return mixed
     */
    public function getPress()
    {
        return $this->press;
    }

    /**
     * @param mixed $press
     * @return PressLang
     */
    public function setPress($press)
    {
        $this->press = $press;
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
     * @return PressLang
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
     * @return PressLang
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
     * @return PressLang
     */
    public function setDescription($description)
    {
        $this->description = $description;
        return $this;
    }
}
