<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Repository;

use Doctrine\DBAL\ConnectionException;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityRepository;
use Doctrine\DBAL\Driver\Statement;

class ArticleRepository extends EntityRepository
{
    /**
     * Get front data for Article
     *
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function getFrontData(int $id_lang, int $limit = 6): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'article', 'oa')
            ->select('oa.id, oa.active, dcl.title, dcl.description, dcl.description_short')
            ->setMaxResults($limit);

        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'article_lang',
            'dcl',
            'dcl.id_article = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $qb->andWhere('oa.active = 1');


        $qb->orderBy('oa.id', 'DESC');


        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Get front Article by ID
     *
     * @param int $article_id
     * @param int $id_lang
     * @return array|false
     */
    public function getFrontArticle(int $article_id, int $id_lang)
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'article', 'oa')
            ->select('oa.id, oa.active, dcl.title, dcl.description, dcl.description_short')
            ->andWhere('oa.id = :id_article')
            ->setParameter('id_article', $article_id)
            ->setMaxResults(1);

        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'article_lang',
            'dcl',
            'dcl.id_article = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $article = $qb->execute()->fetchAssociative();

        if ($article) {
            $article['link'] = \Context::getContext()->link->getModuleLink("gcblog", 'article', [
                'id' => $article['id']
            ]);
        }

        return $article;
    }


    /**
     * Get active Articles
     *
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function getActiveArticles(int $id_lang, int $limit = 10): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'gcblog_article', 'oa')
            ->select('oa.id, oa.active, dcl.title, dcl.description, dcl.description_short')
            ->andWhere('oa.active = 1')
            ->setMaxResults($limit);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'gcblog_article_lang',
            'dcl',
            'dcl.id_gcblog_article = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $qb->orderBy('oa.id', 'DESC');

        return $qb->execute()->fetchAllAssociative();
    }


    /**
     * Find Article by active
     *
     * @param bool $active
     * @return array
     */
    public function findByActive(bool $active): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'gcblog_article', 'oa')
            ->select('oa.id, oa.active, dcl.title, dcl.description, dcl.description_short')
            ->andWhere('oa.active = :active')
            ->setParameter('active', $active);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'gcblog_article_lang',
            'dcl',
            'dcl.id_gcblog_article = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \Context::getContext()->language->id);

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Search Articles by text
     *
     * @param string $searchTerm
     * @param int $id_lang
     * @param int $limit
     * @return array
     */
    public function searchArticles(string $searchTerm, int $id_lang, int $limit = 10): array
    {
        $qb = $this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . 'gcblog_article', 'oa')
            ->select('oa.id, oa.active, dcl.title, dcl.description, dcl.description_short')
            ->setMaxResults($limit);


        $qb->leftJoin(
            'oa',
            _DB_PREFIX_ . 'gcblog_article_lang',
            'dcl',
            'dcl.id_gcblog_article = oa.id AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', $id_lang);

        $qb->andWhere('(dcl.title LIKE :search OR dcl.description LIKE :search OR dcl.description_short LIKE :search)')
           ->setParameter('search', '%' . $searchTerm . '%');

        return $qb->execute()->fetchAllAssociative();
    }

    /**
     * Count total Articles
     *
     * @return int
     */
    public function countTotalArticles(): int
    {
        return (int)$this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Count active Articles
     *
     * @return int
     */
    public function countActiveArticles(): int
    {
        return (int)$this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->where('u.active = 1')
            ->getQuery()
            ->getSingleScalarResult();
    }

}
