<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Grid\Data\Factory;

use PrestaShop\PrestaShop\Core\Grid\Data\GridData;
use PrestaShop\PrestaShop\Core\Grid\Record\RecordCollection;
use PrestaShop\PrestaShop\Core\Image\ImageProviderInterface;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;
use PrestaShop\PrestaShop\Core\Grid\Data\Factory\GridDataFactoryInterface;

/**
 * Gets data
 */
final class CategoryGridDataFactory implements GridDataFactoryInterface
{
    /**
     * @var GridDataFactoryInterface
     */
    private $gridDataFactory;


    /**
     * @var ImageProviderInterface
     */
    private $imageThumbnailProvider;

    /**
     * @param GridDataFactoryInterface $gridDataFactory
     * @param ImageProviderInterface $imageThumbnailProvider

     */
    public function __construct(
        GridDataFactoryInterface $gridDataFactory
        ,ImageProviderInterface $imageThumbnailProvider

    ) {
        $this->gridDataFactory = $gridDataFactory;
        $this->imageThumbnailProvider = $imageThumbnailProvider;

    }

    /**
     * {@inheritdoc}
     */
    public function getData(SearchCriteriaInterface $searchCriteria)
    {
        $data = $this->gridDataFactory->getData($searchCriteria);

        $modifiedRecords = $this->applyModification(
            $data->getRecords()->all()
        );

        return new GridData(
            new RecordCollection($modifiedRecords),
            $data->getRecordsTotal(),
            $data->getQuery()
        );
    }

    /**
     * @param array $mens
     *
     * @return array
     */
    private function applyModification(array $rows)
    {
        foreach ($rows as &$row) {
            $row['logo'] = $this->imageThumbnailProvider->getPath2(
                'category',
                $row['gcblog_category_id'],
                'category',
            );

        }

        return $rows;
    }
}
