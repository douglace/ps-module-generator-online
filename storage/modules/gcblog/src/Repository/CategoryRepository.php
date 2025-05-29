<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Repository;

use Doctrine\DBAL\ConnectionException;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityRepository;
use Doctrine\DBAL\Driver\Statement;

class CategoryRepository extends EntityRepository
{
    /**
     * Get front data for Category
     *
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function getFrontData(int $id_lang, int $limit = 6): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'category', 'oa')
            ->select('oa.id, oa.active, oa.position, dcl.name, dcl.description')
            ->setMaxResults($limit);

        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'category_lang',
            'dcl',
            'dcl.id_category = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $qb->andWhere('oa.active = 1');

        $qb->orderBy('oa.position', 'ASC');



        $qb->orderBy('oa.id', 'DESC');


        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Get front Category by ID
     *
     * @param int $category_id
     * @param int $id_lang
     * @return array|false
     */
    public function getFrontCategory(int $category_id, int $id_lang)
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'category', 'oa')
            ->select('oa.id, oa.active, oa.position, dcl.name, dcl.description')
            ->andWhere('oa.id = :id_category')
            ->setParameter('id_category', $category_id)
            ->setMaxResults(1);

        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'category_lang',
            'dcl',
            'dcl.id_category = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $category = $qb->execute()->fetchAssociative();

        if ($category) {
            $category['link'] = \Context::getContext()->link->getModuleLink("gcblog", 'category', [
                'id' => $category['id']
            ]);
        }

        return $category;
    }

    /**
     * @param array $positionsData
     * @return void
     * @throws ConnectionException
     */
    public function updatePositions(array $positionsData = []): void
    {
        try {
            $this->_em->getConnection()->beginTransaction();

            $i = 0;
            foreach ($positionsData['positions'] as $position) {
                $qb = $this->_em->getConnection()->createQueryBuilder();
                $qb
                    ->update(_DB_PREFIX_ . 'gcblog_category')
                    ->set('position', ':position')
                    ->andWhere('id_gcblog_category = :categoryId')
                    ->setParameter('categoryId', $position['rowId'])
                    ->setParameter('position', $i);

                ++$i;

                $qb->execute();
            }
            $this->_em->getConnection()->commit();
        } catch (Exception $e) {
            $this->_em->getConnection()->rollBack();
        }
    }


    /**
     * Get active Categorys
     *
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function getActiveCategorys(int $id_lang, int $limit = 10): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'gcblog_category', 'oa')
            ->select('oa.id, oa.active, oa.position, dcl.name, dcl.description')
            ->andWhere('oa.active = 1')
            ->setMaxResults($limit);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'gcblog_category_lang',
            'dcl',
            'dcl.id_gcblog_category = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $qb->orderBy('oa.position', 'ASC');

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Get Categorys ordered by position
     *
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function getCategorysByPosition(int $id_lang, int $limit = 10): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'gcblog_category', 'oa')
            ->select('oa.id, oa.active, oa.position, dcl.name, dcl.description')
            ->orderBy('oa.position', 'ASC')
            ->setMaxResults($limit);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'gcblog_category_lang',
            'dcl',
            'dcl.id_gcblog_category = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        return $qb->execute()->fetchAllAssociative();
    }


    /**
     * Find Category by active
     *
     * @param bool $active
     * @return array
     */
    public function findByActive(bool $active): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'gcblog_category', 'oa')
            ->select('oa.id, oa.active, oa.position, dcl.name, dcl.description')
            ->andWhere('oa.active = :active')
            ->setParameter('active', $active);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'gcblog_category_lang',
            'dcl',
            'dcl.id_gcblog_category = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \Context::getContext()->language->id);

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Find Category by position
     *
     * @param int $position
     * @return array
     */
    public function findByPosition(int $position): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'gcblog_category', 'oa')
            ->select('oa.id, oa.active, oa.position, dcl.name, dcl.description')
            ->andWhere('oa.position = :position')
            ->setParameter('position', $position);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'gcblog_category_lang',
            'dcl',
            'dcl.id_gcblog_category = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \Context::getContext()->language->id);

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Search Categorys by text
     *
     * @param string $searchTerm
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function searchCategorys(string $searchTerm, int $id_lang, int $limit = 10): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'gcblog_category', 'oa')
            ->select('oa.id, oa.active, oa.position, dcl.name, dcl.description')
            ->setMaxResults($limit);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'gcblog_category_lang',
            'dcl',
            'dcl.id_gcblog_category = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $qb->andWhere('(dcl.name LIKE :search OR dcl.description LIKE :search)')
           ->setParameter('search', '%' . $searchTerm . '%');

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Count total Categorys
     *
     * @return int
     */
    public function countTotalCategorys(): int
    {
        return (int)$this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Count active Categorys
     *
     * @return int
     */
    public function countActiveCategorys(): int
    {
        return (int)$this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->where('u.active = 1')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Get next position for Category
     *
     * @return int
     */
    public function getNextPosition(): int
    {
        $result = $this->createQueryBuilder('u')
            ->select('MAX(u.position)')
            ->getQuery()
            ->getSingleScalarResult();

        return ($result ?? 0) + 1;
    }

}
