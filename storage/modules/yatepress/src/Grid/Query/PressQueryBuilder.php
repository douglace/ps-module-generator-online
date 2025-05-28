<?php 

declare(strict_types=1);

namespace Yateo\Yatepress\Grid\Query;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use PrestaShop\PrestaShop\Adapter\Configuration;
use PrestaShop\PrestaShop\Core\Grid\Query\Filter\SqlFilters;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;
use PrestaShop\PrestaShop\Core\Grid\Query\AbstractDoctrineQueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\Filter\DoctrineFilterApplicatorInterface;
use PrestaShop\PrestaShop\Core\Grid\Query\DoctrineSearchCriteriaApplicatorInterface;

class PressQueryBuilder extends AbstractDoctrineQueryBuilder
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
            ->select('press.`id` press_id, press.`position`, press.`active`, 1 logo')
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
        $qb->select('COUNT(press.`id`)');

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
            ->from($this->dbPrefix . 'press', 'press')
            ->leftJoin(
                'press',
                $this->dbPrefix . 'press_lang',
                'pressLang',
                'pressLang.`id_press` = press.`id` AND pressLang.`id_lang` = :id_lang'
            )
        ;

        $sqlFilters = new SqlFilters();
        $sqlFilters
            ->addFilter(
                'id',
                'press.`id`',
                SqlFilters::WHERE_STRICT
            );

        $this->filterApplicator->apply($qb, $sqlFilters, $filterValues);


        $qb->setParameter('id_lang', $this->contextLanguageId);

        foreach ($filterValues as $filterName => $filter) {
            if ('title' === $filterName) {
                $qb->andWhere('pressLang.`title` LIKE :title');
                $qb->setParameter('title', '%' . $filter . '%');
                continue;
            }

            if ('description' === $filterName) {
                $qb->andWhere('pressLang.`description` LIKE :description');
                $qb->setParameter('description', '%' . $filter . '%');
                continue;
            }

            if ('rating' === $filterName) {
                $qb->andWhere('press.`rating` = :rating');
                $qb->setParameter('rating', $filter);
                continue;
            }

            // if ('title' === $filterName) {
            //     $qb->andWhere('pressLang.`title` LIKE :title');
            //     $qb->setParameter('title', '%' . $filter . '%');
            //     continue;
            // }

        }

        return $qb;
    }
}