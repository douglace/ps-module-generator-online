<?php

declare(strict_types=1);

namespace Vex6\Testconfig\Form\Provider;

use PrestaShop\PrestaShop\Core\Configuration\DataConfigurationInterface;
use PrestaShop\PrestaShop\Core\Form\FormDataProviderInterface;

class ConfigurationFormDataProvider implements FormDataProviderInterface
{

    /**
     * @var DataConfigurationInterface
     */
    private $configurationData;

    /**
     * @param DataConfigurationInterface $espritConfiguration
     */
    public function __construct(DataConfigurationInterface $configurationData)
    {
        $this->configurationData = $configurationData;
    }

    /**
     * @return array
     */
    public function getData()
    {
        return $this->configurationData->getConfiguration();
    }

    /**
     * @param array $data
     * @return array
     */
    public function setData(array $data)
    {
        return $this->configurationData->updateConfiguration($data);
    }
}