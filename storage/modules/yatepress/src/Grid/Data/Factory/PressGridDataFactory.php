<?php

declare(strict_types=1);

namespace Yateo\Yatepress\Grid\Data\Factory;

use PrestaShop\PrestaShop\Core\Grid\Data\GridData;
use PrestaShop\PrestaShop\Core\Grid\Record\RecordCollection;
use PrestaShop\PrestaShop\Core\Image\ImageProviderInterface;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;
use PrestaShop\PrestaShop\Core\Grid\Data\Factory\GridDataFactoryInterface;

/**
 * Gets data
 */
final class PressGridDataFactory implements GridDataFactoryInterface
{
    /**
     * @var GridDataFactoryInterface
     */
    private $gridDataFactory;


    /**
     * @var ImageProviderInterface
     */
    private $pressLogoThumbnailProvider;

    /**
     * @param GridDataFactoryInterface $gridDataFactory
     * @param ImageProviderInterface $menLogoThumbnailProvider
     */
    public function __construct(
        GridDataFactoryInterface $gridDataFactory
        {{ hasImage }},
        ImageProviderInterface $pressLogoThumbnailProvider

    ) {
        $this->gridDataFactory = $gridDataFactory;
        {{ hasImage }}
        $this->pressLogoThumbnailProvider = $pressLogoThumbnailProvider;

    }

    /**
     * {@inheritdoc}
     */
    public function getData(SearchCriteriaInterface $searchCriteria)
    {
        $data = $this->gridDataFactory->getData($searchCriteria);

        {{ hasImage }}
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
            {{ hasImage }}
            $row['logo'] = $this->pressLogoThumbnailProvider->getPath(
                $row['press_id']
            );

        }

        return $rows;
    }
}
