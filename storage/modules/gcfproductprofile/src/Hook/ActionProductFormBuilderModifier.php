<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Hook;

use Dilios\Gcfproductprofile\Form\Modifier\ProductFormModifier;
use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;

final class ActionProductFormBuilderModifier extends AbstractHook
{
    public function run()
    {
        /** @var ProductFormModifier $productFormModifier */
        $productFormModifier = $this->getModule()->get(ProductFormModifier::class);

        $productId = $this->getParam('id')
            ? new ProductId((int) $this->getParam('id'))
            : null
        ;

        $productFormModifier->modify($productId, $this->getParam('form_builder'));
    }
}