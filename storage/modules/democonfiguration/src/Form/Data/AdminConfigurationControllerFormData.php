<?php

declare(strict_types=1);

namespace Vexi\Democonfiguration\Form\Data;


use PrestaShop\PrestaShop\Core\Configuration\DataConfigurationInterface;
use PrestaShop\PrestaShop\Core\ConfigurationInterface;
class AdminConfigurationControllerFormData implements DataConfigurationInterface
{

    //public const YATEO_ESPRIT_HOME_FIVE_TITLE = 'YATEO_ESPRIT_HOME_FIVE_TITLE';
        public const DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_TITRE = 'DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_TITRE';
    public const DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_DESCRIPTION = 'DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_DESCRIPTION';
    public const DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_NOTE = 'DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_NOTE';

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

        // if ($title = $this->configuration->get(static::YATEO_ESPRIT_HOME_FIVE_TITLE)) {
        //     $return[static::YATEO_ESPRIT_HOME_FIVE_TITLE] = $title;
        // }

        if ($titre = $this->configuration->get(static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_TITRE)) {
            $return[static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_TITRE] = $titre;
        }
        if ($description = $this->configuration->get(static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_DESCRIPTION)) {
            $return[static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_DESCRIPTION] = $description;
        }
        if ($note = $this->configuration->get(static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_NOTE)) {
            $return[static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_NOTE] = $note;
        }

        return $return;
    }

    /**
     * @param array $configuration
     * @return array
     */
    public function updateConfiguration(array $configuration)
    {

        // $this->configuration->set(static::YATEO_ESPRIT_HOME_FIVE_TITLE, $configuration[static::YATEO_ESPRIT_HOME_FIVE_TITLE]);

        $this->configuration->set(static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_TITRE, $configuration[static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_TITRE]);
        $this->configuration->set(static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_DESCRIPTION, $configuration[static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_DESCRIPTION]);
        $this->configuration->set(static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_NOTE, $configuration[static::DEMOCONFIGURATION_ADMINCONFIGURATIONCONTROLLER_NOTE]);

        return [];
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