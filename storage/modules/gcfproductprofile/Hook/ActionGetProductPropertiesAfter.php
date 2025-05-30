<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Hook;

use Dilios\Gcfproductprofile\Repository\CustomProductRepository;
use Dilios\Gcfproductprofile\Uploader\CustomImageUploader;

final class ActionGetProductPropertiesAfter extends AbstractHook
{
    public function run() {
        try {
            /**
             * @var CustomProductRepository $repo
             */
            $repo = $this->getModule()->get('dilios.product.repository.gcfproductprofile_product_custom');
            $params = $this->getParams();
            $product = $params['product'];

            $productId = isset($product['id_product']) ? (int)$product['id_product'] : 0;

            $data = $repo->findByProductId(
                $this->getContext()->language->id,
                $productId
            );

            if ($data) {
                $product['custom_gcfproductprofile'] = $data;
                $params['product'] = $product;
            }

        } catch (\Exception $e) {

        }
    }
}