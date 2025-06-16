<?php

namespace Dilios\Lgcfconfiguration\Adapter;

use HelperList;
use ImageManager;
use PrestaShop\PrestaShop\Core\Image\ImageProviderInterface;
use PrestaShop\PrestaShop\Core\Image\Parser\ImageTagSourceParserInterface;

class ImageThumbnailProvider implements ImageProviderInterface
{
    /**
     * @var ImageTagSourceParserInterface
     */
    private $imageTagSourceParser;

    /**
     * @param ImageTagSourceParserInterface $imageTagSourceParser
     */
    public function __construct(
        ImageTagSourceParserInterface $imageTagSourceParser
    ) {
        $this->imageTagSourceParser = $imageTagSourceParser;
    }

    /**
     * {@inheritdoc}
     */
    public function getPath2($path, $objectId, $entityName = "")
    {
        $pathToImage = _PS_MODULE_DIR_ . 'lgcfconfiguration/views/images/' . $path. '/' . $objectId . '.jpg';

        $imageTag = ImageManager::thumbnail(
            $pathToImage,
            $entityName . $objectId . '.jpg',
            HelperList::LIST_THUMBNAIL_SIZE
        );

        return $this->imageTagSourceParser->parse($imageTag);
    }

    /**
     * {@inheritdoc}
     */
    public function getPath($objetId)
    {
        return "";
    }
}
