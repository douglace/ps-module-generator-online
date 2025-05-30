<?php

declare(strict_types=1);

namespace Yateo\ProductField\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="{{ AuthorName }}\{{ ModuleName }}\Repository\CustomProductRepository")
 * @ORM\HasLifecycleCallbacks()
 */
class CustomProduct{{ ModuleName }}Lang
{
    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="{{ AuthorName }}\{{ ModuleName }}\Entity\CustomProduct{{ ModuleName }}", inversedBy="customProductLangs")
     * @ORM\JoinColumn(name="id_custom_product_{{ moduleName }}", referencedColumnName="id", nullable=false)
     */
    private $customProduct;

    /**
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity="PrestaShopBundle\Entity\Lang")
     * @ORM\JoinColumn(name="id_lang", referencedColumnName="id_lang", nullable=false, onDelete="CASCADE")
     */
    private $lang;

    {{ properties }}

    /**
     * @return mixed
     */
    public function getCustomProduct()
    {
        return $this->customProduct;
    }

    /**
     * @param YateoExtraProductField $field
     * @return YateoExtraProductFieldLang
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
     * @return YateoExtraProductFieldLang
     */
    public function setLang($lang)
    {
        $this->lang = $lang;
        return $this;
    }

    {{ gettersAndSetters }}
}
