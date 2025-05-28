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
            ->select('article.`id` article_id, article.`position`, article.`active`, 1 logo')
            ->addSelect('dcl.`id_lang`, dcl.`title`, dcl.`description`, dcl.`resume`')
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
        $qb->select('COUNT(article.`id`)');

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
            ->from($this->dbPrefix . 'article', 'article')
            ->leftJoin(
                'article',
                $this->dbPrefix . 'article_lang',
                'articleLang',
                'articleLang.`id_article` = article.`id` AND articleLang.`id_lang` = :id_lang'
            )
        ;

        $sqlFilters = new SqlFilters();
        $sqlFilters
            ->addFilter(
                'id',
                'article.`id`',
                SqlFilters::WHERE_STRICT
            );

        $this->filterApplicator->apply($qb, $sqlFilters, $filterValues);


        $qb->setParameter('id_lang', $this->contextLanguageId);

        foreach ($filterValues as $filterName => $filter) {
            if ('title' === $filterName) {
                $qb->andWhere('articleLang.`title` LIKE :title');
                $qb->setParameter('title', '%' . $filter . '%');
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