<?php

declare(strict_types=1);

namespace Dilios\ProductField\Repository;

use Doctrine\ORM\EntityRepository;

class CustomProductRepository extends EntityRepository
{
    public function findByProductId(int $id_lang, int $productId)
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'custom_product_gcfproductprofile', 'cp')
            ->select('*')
            {{ if hasLang}}
            ->leftJoin(
                'cp',
                _DB_PREFIX_ . 'custom_product_gcfproductprofile_lang',
                'cpl',
                'cpl.`id_custom_product` = cp.`id` AND cpl.`id_lang` = :lang'
            )

            ->andWhere('cp.id_product = :productId')
            ->setParameter('productId', $productId)
            ->setParameter('lang', $productId);

        return $qb->execute()->fetchAssociative();
    }
}
