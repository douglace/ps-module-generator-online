<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="Dilios\Gcfproductprofile\Repository\CustomProductRepository")
 * @ORM\HasLifecycleCallbacks()
 */
class CustomProductGcfproductprofile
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
     * @var int
     * @ORM\Column(name="id_product", type="integer")
     */
    private $productId;

    /**
     * @ORM\OneToMany(targetEntity="Dilios\Gcfproductprofile\Entity\CustomProductGcfproductprofileLang", cascade={"persist", "remove"}, mappedBy="customProduct")
     */
    private $customProductLangs;

    /**
     * @ORM\Column(name="id_shop", type="integer")
     */
    private $shopId;

    /**
     * @var int
     *
     * @ORM\Column(name="fruite", type="integer")
     */
    private $fruite;

    /**
     * @var int
     *
     * @ORM\Column(name="frais", type="integer")
     */
    private $frais;

    /**
     * @var int
     *
     * @ORM\Column(name="leger", type="integer")
     */
    private $leger;

    /**
     * @var int
     *
     * @ORM\Column(name="sec", type="integer")
     */
    private $sec;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->customProductLangs = new ArrayCollection();

    }

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function setId(int $id): CustomProductGcfproductprofile
    {
        $this->id = $id;
        return $this;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function setProductId(int $productId): CustomProductGcfproductprofile
    {
        $this->productId = $productId;
        return $this;
    }

    public function getCustomProductLangs()
    {
        return $this->customProductLangs;
    }

    public function addCustomProductLang(CustomProductGcfproductprofileLang $customProductLang): CustomProductGcfproductprofile
    {
        $this->customProductLangs[] = $customProductLang;
        $customProductLang->setCustomProduct($this);
        return $this;
    }

    public function getShopId()
    {
        return $this->shopId;
    }

    public function setShopId(int $shopId): CustomProductGcfproductprofile
    {
        $this->shopId = $shopId;
        return $this;
    }

    /**
     * @return int
     */
    public function getFruite()
    {
        return $this->fruite;
    }

    /**
     * @param int $fruite
     * @return CustomProductGcfproductprofile
     */
    public function setFruite($fruite)
    {
        $this->fruite = $fruite;
        return $this;
    }

    /**
     * @return int
     */
    public function getFrais()
    {
        return $this->frais;
    }

    /**
     * @param int $frais
     * @return CustomProductGcfproductprofile
     */
    public function setFrais($frais)
    {
        $this->frais = $frais;
        return $this;
    }

    /**
     * @return int
     */
    public function getLeger()
    {
        return $this->leger;
    }

    /**
     * @param int $leger
     * @return CustomProductGcfproductprofile
     */
    public function setLeger($leger)
    {
        $this->leger = $leger;
        return $this;
    }

    /**
     * @return int
     */
    public function getSec()
    {
        return $this->sec;
    }

    /**
     * @param int $sec
     * @return CustomProductGcfproductprofile
     */
    public function setSec($sec)
    {
        $this->sec = $sec;
        return $this;
    }
}
