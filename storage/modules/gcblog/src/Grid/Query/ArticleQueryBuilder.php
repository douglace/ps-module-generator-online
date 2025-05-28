<?php 

declare(strict_types=1);

namespace Dilios\Gcblog\Grid\Query;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use PrestaShop\PrestaShop\Adapter\Configuration;
use PrestaShop\PrestaShop\Core\Grid\Query\Filter\SqlFilters;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;
use PrestaShop\PrestaShop\Core\Grid\Query\AbstractDoctrineQueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\Filter\DoctrineFilterApplicatorInterface;
use PrestaShop\PrestaShop\Core\Grid\Query\DoctrineSearchCriteriaApplicatorInterface;

class ArticleQueryBuilder extends AbstractDoctrineQueryBuilder
{

    /**
     * @var DoctrineSearchCriteriaApplicatorInterface
     */
    private $searchCriteriaApplicator;

    /**
     * @var int
     */
    private $contextLanguageId;


    /**
     * @var DoctrineFilterApplicatorInterface
     */
    private $filterApplicator;


    public function __construct(
        Connection $connection,
        string $dbPrefix,
        DoctrineSearchCriteriaApplicatorInterface $searchCriteriaApplicator,
        int $contextLanguageId,
        DoctrineFilterApplicatorInterface $filterApplicator
    ) {
        parent::__construct($connection, $dbPrefix);
        $this->searchCriteriaApplicator = $searchCriteriaApplicator;
        $this->contextLanguageId = $contextLanguageId;
        $this->filterApplicator = $filterApplicator;
    }

    /**
     * {@inheritdoc}
     */
    public function getSearchQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder
    {
        $qb = $this->getQueryBuilder($searchCriteria->getFilters());
        $qb
            ->select('gcblog_article.`id_gcblog_article` article_id 
               , gcblog_article.* 

               , 1 logo

            ')
            ->addSelect('gcblog_article_lang.*')

        ;

        $this->searchCriteriaApplicator
            ->applyPagination($searchCriteria, $qb)
            ->applySorting($searchCriteria, $qb)
        ;

        return $qb;
    }

    /**
     * {@inheritdoc}
     */
    public function getCountQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder
    {
        $qb = $this->getQueryBuilder($searchCriteria->getFilters());
        $qb->select('COUNT(gcblog_article.`id_gcblog_article`)');

        return $qb;
    }

    /**
     * Gets query builder.
     *
     * @param array $filterValues
     *
     * @return QueryBuilder
     */
    private function getQueryBuilder(array $filterValues): QueryBuilder
    {
        $qb = $this->connection
            ->createQueryBuilder()
            ->from($this->dbPrefix . 'gcblog_article', 'gcblog_article')
            ->leftJoin(
                'gcblog_article',
                $this->dbPrefix . 'gcblog_article_lang',
                'gcblog_article_lang',
                'gcblog_article_lang.`id_gcblog_article` = gcblog_article.`id_gcblog_article` AND gcblog_article_lang.`id_lang` = :id_lang'
            )

        ;

        $sqlFilters = new SqlFilters();
        $sqlFilters
            ->addFilter(
                'id',
                'gcblog_article.`id_gcblog_article`',
                SqlFilters::WHERE_STRICT
            );

        $this->filterApplicator->apply($qb, $sqlFilters, $filterValues);


        $qb->setParameter('id_lang', $this->contextLanguageId);

        foreach ($filterValues as $filterName => $filter) {
            if ('title' === $filterName) {
                $qb->andWhere('gcblog_article_lang.`title` LIKE :title');
                $qb->setParameter('title', '%' . $filter . '%');
                continue;
            }

            if ('description' === $filterName) {
                $qb->andWhere('gcblog_article_lang.`description` LIKE :description');
                $qb->setParameter('description', '%' . $filter . '%');
                continue;
            }

            if ('description_short' === $filterName) {
                $qb->andWhere('gcblog_article_lang.`description_short` LIKE :description_short');
                $qb->setParameter('description_short', '%' . $filter . '%');
                continue;
            }

            // if ('title' === $filterName) {
            //     $qb->andWhere('articleLang.`title` LIKE :title');
            //     $qb->setParameter('title', '%' . $filter . '%');
            //     continue;
            // }

        }

        return $qb;
    }
}