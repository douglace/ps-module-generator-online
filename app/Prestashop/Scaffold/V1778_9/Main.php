<?php

namespace App\Prestashop\Scaffold\V1778_9;

use App\Prestashop\Query\Query;
use App\Prestashop\Scaffold\MainScaffoldInterface;
use App\Prestashop\Scaffold\V1778_9\Module\ModuleName;
use App\Prestashop\Scaffold\V1778_9\Module\Config\Admin\AdminServices;
use App\Prestashop\Scaffold\V1778_9\Module\Config\Front\FrontServices;
use App\Prestashop\Scaffold\V1778_9\Module\Config\Routes;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Adapter\ImageAdapter;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Hook;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Install\Installer;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Command\AbstractCommand;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Command\Command;
use App\Prestashop\Scaffold\V1778_9\Module\Src\CommandBuilder\CommandBuilder;
use App\Prestashop\Scaffold\V1778_9\Module\Src\CommandHandler\CommandHandler;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Controller\AdminController;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Entity\Entity;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Exception\Exception;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Form\Type\FormType;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Form\Provider\FormDataProvider;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Form\DataHandler\FormDataHandler;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Form\Data\FormData;
use App\Prestashop\Scaffold\V1778_9\Module\Src\ValueObject\EntityId;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Uploader\CustomImageUploader;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Query\GetEntityState;
use App\Prestashop\Scaffold\V1778_9\Module\Src\QueryHandler\GetEntityStateHandler;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Grid\Data\Factory\GridDataFactory;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Grid\Definition\DefinitionFactory;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Grid\Filters\Filters;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Grid\Query\QueryBuilder;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Repository\EntityRepository;
use App\Prestashop\Scaffold\V1778_9\Module\Views\Assets;
use App\Prestashop\Scaffold\V1778_9\Module\Views\Templates\Admin\Configure;
use App\Prestashop\Scaffold\V1778_9\Module\Views\Templates\Admin\Create;
use App\Prestashop\Scaffold\V1778_9\Module\Views\Templates\Admin\Grid;
use App\Prestashop\Scaffold\V1778_9\Module\Controllers\FrontController;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Domain\Custom\Product\CustomProductCommand;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Domain\Custom\Product\CustomProductCommandHandler;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Entity\CustomProductEntity;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Form\Modifier\ProductFormModifier;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Form\Type\CustomProductTabType;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Hook\CustomProductHook;
use App\Prestashop\Scaffold\V1778_9\Module\Views\Templates\Front\Front;
use App\Prestashop\Scaffold\V1778_9\Module\Src\Repository\CustomProductRepository;
use App\Prestashop\Scaffold\V1778_9\Module\Views\Templates\Hook as TemplateHook;
use App\Prestashop\Stub;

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

    public function __construct(private Query $query) {}

    /**
     * @return Stub[]
     */
    public function handle(): array
    {
        $stubs = [];

        foreach ($this->_scaffold as $scaffold) {
            $class = new $scaffold($this->query);
            $stubs = array_merge($stubs, $class->getStubs());
        }
        
        return $stubs;
    }
}
