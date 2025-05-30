<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="Dilios\Gcfproductprofile\Repository\CustomProductRepository")
 * @ORM\HasLifecycleCallbacks()
 */
class CustomProductGcfproductprofileLang
{
    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="Dilios\Gcfproductprofile\Entity\CustomProductGcfproductprofile", inversedBy="customProductLangs")
     * @ORM\JoinColumn(name="id_custom_product_gcfproductprofile", referencedColumnName="id", nullable=false)
     */
    private $customProduct;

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
    public function getCustomProduct()
    {
        return $this->customProduct;
    }

    /**
     * @param CustomProductGcfproductprofile $customProduct
     * @return CustomProductGcfproductprofileLang
     */
    public function setCustomProduct($customProduct)
    {
        $this->customProduct = $customProduct;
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
     * @return CustomProductGcfproductprofileLang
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
     * @return CustomProductGcfproductprofileLang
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
     * @return CustomProductGcfproductprofileLang
     */
    public function setDescription($description)
    {
        $this->description = $description;
        return $this;
    }
} 