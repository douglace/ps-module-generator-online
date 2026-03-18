<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9;

use OpenInTech\PrestashopModuleGenerator\ModuleConfig;
use OpenInTech\PrestashopModuleGenerator\Scaffold\MainScaffoldInterface;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\ModuleName;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Config\Admin\AdminServices;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Config\Front\FrontServices;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Config\Routes;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Adapter\ImageAdapter;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Hook;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Install\Installer;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Command\AbstractCommand;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Command\Command;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\CommandBuilder\CommandBuilder;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\CommandHandler\CommandHandler;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Controller\AdminController;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Entity\Entity;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Exception\Exception;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Form\Type\FormType;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Form\Provider\FormDataProvider;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Form\DataHandler\FormDataHandler;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Form\Data\FormData;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\ValueObject\EntityId;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Uploader\CustomImageUploader;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Query\GetEntityState;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\QueryHandler\GetEntityStateHandler;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Grid\Data\Factory\GridDataFactory;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Grid\Definition\DefinitionFactory;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Grid\Filters\Filters;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Grid\Query\QueryBuilder;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Repository\EntityRepository;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Views\Assets;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Views\Templates\Admin\Configure;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Views\Templates\Admin\Create;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Views\Templates\Admin\Grid;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Controllers\FrontController;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Domain\Custom\Product\CustomProductCommand;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Domain\Custom\Product\CustomProductCommandHandler;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Entity\CustomProductEntity;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Form\Modifier\ProductFormModifier;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Form\Type\CustomProductTabType;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Hook\CustomProductHook;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Repository\CustomProductRepository;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Views\Templates\Front\Front;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Views\Templates\Hook as TemplateHook;
use OpenInTech\PrestashopModuleGenerator\Stub;

class Main implements MainScaffoldInterface
{
    private $_scaffold = [
        ModuleName::class,
        AdminServices::class,
        FrontServices::class,
        Routes::class,
        ImageAdapter::class,
        Hook::class,
        Installer::class,
        AbstractCommand::class,
        CommandBuilder::class,
        CommandHandler::class,
        AdminController::class,
        Entity::class,
        Command::class,
        Exception::class,
        FormType::class,
        FormDataProvider::class,
        FormDataHandler::class,
        EntityId::class,
        CustomImageUploader::class,
        GetEntityState::class,
        GetEntityStateHandler::class,
        GridDataFactory::class,
        DefinitionFactory::class,
        Filters::class,
        QueryBuilder::class,
        EntityRepository::class,
        Assets::class,
        Configure::class,
        Create::class,
        Grid::class,
        TemplateHook::class,
        CustomProductCommand::class,
        CustomProductCommandHandler::class,
        CustomProductEntity::class,
        ProductFormModifier::class,
        CustomProductTabType::class,
        CustomProductHook::class,
        CustomProductRepository::class,
        FormData::class,
        Front::class,
        FrontController::class,
    ];

    public function __construct(private ModuleConfig $config) {}

    /**
     * @return Stub[]
     */
    public function handle(): array
    {
        $stubs = [];

        foreach ($this->_scaffold as $scaffold) {
            $class = new $scaffold($this->config);
            $stubs = array_merge($stubs, $class->getStubs());
        }

        return $stubs;
    }
}
