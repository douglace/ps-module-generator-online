<?php

declare(strict_types=1);

namespace Yateo\Yatepress\Repository;

use Doctrine\DBAL\ConnectionException;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityRepository;
use Doctrine\DBAL\Driver\Statement;

class PressRepository extends EntityRepository
{
    /**
     * Get front data for Press
     *
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function getFrontData(int $id_lang, int $limit = 6): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'press', 'oa')
            ->select('oa.id, oa.active, oa.rating, oa.position, dcl.title, dcl.description')
            ->setMaxResults($limit);

        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'press_lang',
            'dcl',
            'dcl.id_press = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $qb->andWhere('oa.active = 1');

        $qb->orderBy('oa.position', 'ASC');

        $qb->orderBy('oa.id', 'DESC');


        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Get front Press by ID
     *
     * @param int $press_id
     * @param int $id_lang
     * @return array|false
     */
    public function getFrontPress(int $press_id, int $id_lang)
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'press', 'oa')
            ->select('oa.id, oa.active, oa.rating, oa.position, dcl.title, dcl.description')
            ->andWhere('oa.id = :id_press')
            ->setParameter('id_press', $press_id)
            ->setMaxResults(1);

        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'press_lang',
            'dcl',
            'dcl.id_press = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $press = $qb->execute()->fetchAssociative();

        if ($press) {
            $press['link'] = \Context::getContext()->link->getModuleLink("yatepress", 'press', [
                'id' => $press['id']
            ]);
        }

        return $press;
    }


    /**
     * Get active Presss
     *
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function getActivePresss(int $id_lang, int $limit = 10): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'press', 'oa')
            ->select('oa.id, oa.active, oa.rating, oa.position, dcl.title, dcl.description')
            ->andWhere('oa.active = 1')
            ->setMaxResults($limit);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'press_lang',
            'dcl',
            'dcl.id_press = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $qb->orderBy('oa.position', 'ASC');

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Get Presss ordered by position
     *
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function getPresssByPosition(int $id_lang, int $limit = 10): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'press', 'oa')
            ->select('oa.id, oa.active, oa.rating, oa.position, dcl.title, dcl.description')
            ->orderBy('oa.position', 'ASC')
            ->setMaxResults($limit);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'press_lang',
            'dcl',
            'dcl.id_press = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        return $qb->execute()->fetchAllAssociative();
    }


    /**
     * Find Press by active
     *
     * @param bool $active
     * @return array
     */
    public function findByActive(bool $active): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'press', 'oa')
            ->select('oa.id, oa.active, oa.rating, oa.position, dcl.title, dcl.description')
            ->andWhere('oa.active = :active')
            ->setParameter('active', $active);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'press_lang',
            'dcl',
            'dcl.id_press = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \Context::getContext()->language->id);

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Find Press by rating
     *
     * @param int $rating
     * @return array
     */
    public function findByRating(int $rating): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'press', 'oa')
            ->select('oa.id, oa.active, oa.rating, oa.position, dcl.title, dcl.description')
            ->andWhere('oa.rating = :rating')
            ->setParameter('rating', $rating);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'press_lang',
            'dcl',
            'dcl.id_press = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \Context::getContext()->language->id);

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Find Press by position
     *
     * @param int $position
     * @return array
     */
    public function findByPosition(int $position): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'press', 'oa')
            ->select('oa.id, oa.active, oa.rating, oa.position, dcl.title, dcl.description')
            ->andWhere('oa.position = :position')
            ->setParameter('position', $position);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'press_lang',
            'dcl',
            'dcl.id_press = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \Context::getContext()->language->id);

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Search Presss by text
     *
     * @param string $searchTerm
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function searchPresss(string $searchTerm, int $id_lang, int $limit = 10): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'press', 'oa')
            ->select('oa.id, oa.active, oa.rating, oa.position, dcl.title, dcl.description')
            ->setMaxResults($limit);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'press_lang',
            'dcl',
            'dcl.id_press = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $qb->andWhere('(dcl.title LIKE :search OR dcl.description LIKE :search)')
            ->setParameter('search', '%' . $searchTerm . '%');

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Count total Presss
     *
     * @return int
     */
    public function countTotalPresss(): int
    {
        return (int)$this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Count active Presss
     *
     * @return int
     */
    public function countActivePresss(): int
    {
        return (int)$this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->where('u.active = 1')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Get next position for Press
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
