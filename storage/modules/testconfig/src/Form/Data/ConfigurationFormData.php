<?php

declare(strict_types=1);

namespace Vex6\Testconfig\Form\Data;

use PrestaShop\PrestaShop\Core\Configuration\AbstractMultistoreConfiguration;

use PrestaShop\PrestaShop\Core\ConfigurationInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vex6\Testconfig\Uploader\CustomImageUploader;

class ConfigurationFormData implements AbstractMultistoreConfiguration
{

    //public const YATEO_ESPRIT_HOME_FIVE_TITLE = 'YATEO_ESPRIT_HOME_FIVE_TITLE';
        public const TESTCONFIG_CONFIGURATION_NAME = 'TESTCONFIG_CONFIGURATION_NAME';
    public const TESTCONFIG_CONFIGURATION_NAME_LANG = 'TESTCONFIG_CONFIGURATION_NAME_LANG';
    public const TESTCONFIG_CONFIGURATION_DESCRIPTION = 'TESTCONFIG_CONFIGURATION_DESCRIPTION';
    public const TESTCONFIG_CONFIGURATION_DESCRIPTION_LANG = 'TESTCONFIG_CONFIGURATION_DESCRIPTION_LANG';
    public const TESTCONFIG_CONFIGURATION_TEST = 'TESTCONFIG_CONFIGURATION_TEST';
    public const TESTCONFIG_CONFIGURATION_HOME = 'TESTCONFIG_CONFIGURATION_HOME';
    public const TESTCONFIG_CONFIGURATION_TOTAL = 'TESTCONFIG_CONFIGURATION_TOTAL';
    public const TESTCONFIG_CONFIGURATION_ACTIVE = 'TESTCONFIG_CONFIGURATION_ACTIVE';

    /**
     * @var ConfigurationInterface
     */
    private $configuration;

    /**
     * @param ConfigurationInterface $configuration
     */
    public function __construct(ConfigurationInterface $configuration)
    {
        $this->configuration = $configuration;
    }

    /**
     * @return array
     */
    public function getConfiguration()
    {
        $return = [];

        $shopConstraint = $this->getShopConstraint();

        if ($name = $this->configuration->get(static::TESTCONFIG_CONFIGURATION_NAME)) {
            $return[static::TESTCONFIG_CONFIGURATION_NAME] = $name;
        }
        if ($nameLang = $this->configuration->get(static::TESTCONFIG_CONFIGURATION_NAME_LANG)) {
            $return[static::TESTCONFIG_CONFIGURATION_NAME_LANG] = $nameLang;
        }
        if ($description = $this->configuration->get(static::TESTCONFIG_CONFIGURATION_DESCRIPTION)) {
            $return[static::TESTCONFIG_CONFIGURATION_DESCRIPTION] = $description;
        }
        if ($descriptionLang = $this->configuration->get(static::TESTCONFIG_CONFIGURATION_DESCRIPTION_LANG)) {
            $return[static::TESTCONFIG_CONFIGURATION_DESCRIPTION_LANG] = $descriptionLang;
        }
        if ($test = $this->configuration->get(static::TESTCONFIG_CONFIGURATION_TEST)) {
            $return[static::TESTCONFIG_CONFIGURATION_TEST] = $test;
        }            $return[static::TESTCONFIG_CONFIGURATION_HOME] = $home;
        }
        if ($total = $this->configuration->get(static::TESTCONFIG_CONFIGURATION_TOTAL)) {
            $return[static::TESTCONFIG_CONFIGURATION_TOTAL] = $total;
        }
        if ($active = $this->configuration->get(static::TESTCONFIG_CONFIGURATION_ACTIVE, null, $shopConstraint)) {
            $return[static::TESTCONFIG_CONFIGURATION_ACTIVE] = $active;
        }

        return $return;
    }

    /**
     * @param array $configuration
     * @return array
     */
    public function updateConfiguration(array $configuration)
    {

        $shopConstraint = $this->getShopConstraint();

        $this->configuration->set(static::TESTCONFIG_CONFIGURATION_NAME, $configuration[static::TESTCONFIG_CONFIGURATION_NAME]);
        $this->configuration->set(static::TESTCONFIG_CONFIGURATION_NAME_LANG, $configuration[static::TESTCONFIG_CONFIGURATION_NAME_LANG]);
        $this->configuration->set(static::TESTCONFIG_CONFIGURATION_DESCRIPTION, $configuration[static::TESTCONFIG_CONFIGURATION_DESCRIPTION]);
        $this->configuration->set(static::TESTCONFIG_CONFIGURATION_DESCRIPTION_LANG, $configuration[static::TESTCONFIG_CONFIGURATION_DESCRIPTION_LANG], null, ['html' => true]);
        $this->configuration->set(static::TESTCONFIG_CONFIGURATION_TEST, $configuration[static::TESTCONFIG_CONFIGURATION_TEST]);
        $this->uploadImage($configuration[static::TESTCONFIG_CONFIGURATION_HOME]);
        $this->configuration->set(static::TESTCONFIG_CONFIGURATION_TOTAL, $configuration[static::TESTCONFIG_CONFIGURATION_TOTAL]);
        $this->updateConfigurationValue(static::TESTCONFIG_CONFIGURATION_ACTIVE, static::TESTCONFIG_CONFIGURATION_ACTIVE, $configuration, $shopConstraint);

        return [];
    }

    private function uploadImage($image)
    {

        if($image == null || !($image instanceof UploadedFile)) {
            return false;
        }

        $uploader = new CustomImageUploader();
        $uploader->upload(uniqid(), $image);
    }

    /**
     * @param array $configuration
     * @return bool
     */
    public function validateConfiguration(array $configuration)
    {
        return true;
    }
}