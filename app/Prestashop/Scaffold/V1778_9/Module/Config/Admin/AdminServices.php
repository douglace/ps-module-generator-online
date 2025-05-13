<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Config\Admin;

use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Query\Query;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class AdminServices implements ModuleSubInterface
{
    public function __construct(private Query $query) {}

    public function getStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getName());
        $stub->setExt('yml');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/admin/services.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/config/admin';
    }

    public function getName(): string
    {
        return 'services';
    }

    public function getReplaces(): array
    {

        return [
            "adminServices" => $this->buildServices(),
        ];
    }

    public function getConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return true;
    }

    private function buildServices(): string
    {
        if (!$this->query->hasAdminController()) {
            return "";
        }

        $controllers = $this->query->getAdminControllers();
        $services = "";

        foreach ($controllers as $controller) {
            if (isset($controller['entityId'])) {
                $entity = $this->query->getEntityById($controller['entityId']);
                $services .= $this->servicesByEntity($entity);
            } else {
                $services .= "";
            }
        }


        return $services;
    }

    public function servicesByEntity($entity): string
    {
        $moduleName = Str::lower($this->query->getModuleName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $entityName = Str::lower($entity['name']);
        $EntityName = Str::ucfirst($entity['name']);
        $hasImage = false;
        $position = false;
        $status = false;

        $services = <<<EOT
        # GRID
          {$moduleName}.{$entityName}.grid.definition.factory:
              public: true
              class : '{$ModuleName}\\{$EntityName}\Grid\Definition\Factory\\{$EntityName}DefinitionFactory'
              parent: 'prestashop.core.grid.definition.factory.abstract_grid_definition'

          {$moduleName}.{$entityName}.grid.query_builder:
              class: '{$ModuleName}\\{$EntityName}\Grid\Query\\{$EntityName}QueryBuilder'
              parent: 'prestashop.core.grid.abstract_query_builder'
              public: true
              arguments:
                - '@prestashop.core.query.doctrine_search_criteria_applicator'
                - "@=service('prestashop.adapter.legacy.context').getContext().language.id"
                - '@prestashop.core.grid.query.filter.doctrine_filter_applicator'

          {$moduleName}.{$entityName}.grid.data.factory:
              class: '%prestashop.core.grid.data.factory.doctrine_grid_data_factory%'
              arguments:
                - '@{$moduleName}.{$entityName}.grid.query_builder'
                - '@prestashop.core.hook.dispatcher'
                - '@prestashop.core.grid.query.doctrine_query_parser'
                - '{$EntityName}'
        EOT;

        if ($hasImage) {
            $services .= <<<EOT

            {$moduleName}.{$entityName}.grid.data.factory.decorator:
                class: '{$ModuleName}\\{$EntityName}\Grid\Data\Factory\\{$EntityName}GridDataFactory'
                arguments:
                    - '@{$moduleName}.{$entityName}.grid.data.factory'
                    - '@{$moduleName}.{$entityName}.adapter.logo_thumbnail_provider'

            # IMAGE PROVIDER

            {$moduleName}.{$entityName}.adapter.logo_thumbnail_provider:
                class: '{$ModuleName}\\{$EntityName}\Adapter\LogoThumbnailProvider'
                arguments:
                    - '@prestashop.core.image.parser.image_tag_source_parser'
            EOT;
        } else {
            $services .= <<<EOT

            {$moduleName}.{$entityName}.grid.data.factory.decorator:
                class: '{$ModuleName}\\{$EntityName}\Grid\Data\Factory\\{$EntityName}GridDataFactory'
                arguments:
                    - '@{$moduleName}.{$entityName}.grid.data.factory'
            EOT;
        }

        $services .= <<<EOT

        {$moduleName}.{$entityName}.grid.grid_factory:
            class: 'PrestaShop\PrestaShop\Core\Grid\GridFactory'
            arguments:
                - '@{$moduleName}.{$entityName}.grid.definition.factory'
                - '@{$moduleName}.{$entityName}.grid.data.factory.decorator'
                - '@prestashop.core.grid.filter.form_factory'
                - '@prestashop.core.hook.dispatcher'

        
        # FORM TYPE

        {$moduleName}.{$entityName}.type.crud:
            class: '{$ModuleName}\\{$EntityName}\Form\Type\{$EntityName}Type'
            parent: 'form.type.translatable.aware'
            public: true
            arguments:
                - '@{$moduleName}.{$entityName}.repository.crud'
                - '@=service("prestashop.adapter.data_provider.currency").getDefaultCurrency()'
            tags:
                - { name: form.type }

        {$moduleName}.{$entityName}.form.identifiable.object.builder:
            class: 'PrestaShop\PrestaShop\Core\Form\IdentifiableObject\Builder\FormBuilder'
            factory: 'prestashop.core.form.builder.form_builder_factory:create'
            arguments:
                - '{$ModuleName}\\{$EntityName}\Form\Type\{$EntityName}Type'
                - '@{$moduleName}.{$entityName}.form.identifiable_object.data.provider'

        {$moduleName}.{$entityName}.form.identifiable_object.data.provider:
            class: '{$ModuleName}\\{$EntityName}\Form\Provider\{$EntityName}FormDataProvider'
            arguments:
                - '@{$moduleName}.{$entityName}.repository.crud'

        # FORM

        {$moduleName}.{$entityName}.form.identifiable.object.builder:
            class: 'PrestaShop\PrestaShop\Core\Form\IdentifiableObject\Builder\FormBuilder'
            factory: 'prestashop.core.form.builder.form_builder_factory:create'
            arguments:
                - '{$ModuleName}\\{$EntityName}\Form\Type\{$EntityName}Type'
                - '@{$moduleName}.{$entityName}.form.identifiable_object.data.provider'

        {$moduleName}.{$entityName}.form.identifiable_object.data.provider:
            class: '{$ModuleName}\\{$EntityName}\Form\Provider\{$EntityName}FormDataProvider'
            arguments:
                - '@{$moduleName}.{$entityName}.repository.crud'

        # COMMAND HANDLER

        {$moduleName}.{$entityName}.command.builder.crud:
            class: '{$ModuleName}\\{$EntityName}\CommandBuilder\{$EntityName}CommandBuilder'

        {$moduleName}.{$entityName}.form.identifiable.object.data.handler:
            class: '{$ModuleName}\\{$EntityName}\Form\DataHandler\{$EntityName}FormDataHandler'
            arguments:
                - '@prestashop.core.command_bus'
                - '@{$moduleName}.{$entityName}.command.builder.crud'

        {$moduleName}.{$entityName}.form.identifiable.object.handler:
            class: 'PrestaShop\PrestaShop\Core\Form\IdentifiableObject\Handler\FormHandler'
            factory: 'prestashop.core.form.identifiable_object.handler.form_handler_factory:create'
            arguments:
                - '@{$moduleName}.{$entityName}.form.identifiable.object.data.handler'

        {$moduleName}.{$entityName}.command.handler.add_{$entityName}:
            class: '{$ModuleName}\\{$EntityName}\CommandHandler\Add{$EntityName}CommandHandler'
            arguments:
                - '@prestashop.core.admin.lang.repository'
                - '@{$moduleName}.{$entityName}.repository.crud'
                - '@doctrine.orm.default_entity_manager'
            tags:
                - { name: 'tactician.handler', command: '{$ModuleName}\\{$EntityName}\Command\Add{$EntityName}Command' }

        {$moduleName}.{$entityName}.command.handler.edit_{$entityName}:
            class: '{$ModuleName}\\{$EntityName}\CommandHandler\Edit{$EntityName}CommandHandler'
            arguments:
                - '@prestashop.core.admin.lang.repository'
                - '@{$moduleName}.{$entityName}.repository.crud'
                - '@doctrine.orm.default_entity_manager'
            tags:
                - { name: 'tactician.handler', command: '{$ModuleName}\\{$EntityName}\Command\Edit{$EntityName}Command' }

        {$moduleName}.{$entityName}.command.handler.delete_{$entityName}:
            class: '{$ModuleName}\\{$EntityName}\CommandHandler\Delete{$EntityName}CommandHandler'
            arguments:
                - '@{$moduleName}.{$entityName}.repository.crud'
                - '@doctrine.orm.default_entity_manager'
            tags:
                - { name: 'tactician.handler', command: '{$ModuleName}\\{$EntityName}\Command\Delete{$EntityName}Command' }

        {$moduleName}.{$entityName}.command_handler.bulk_delete_{$entityName}_handler:
            class: {$ModuleName}\\{$EntityName}\CommandHandler\BulkDelete{$EntityName}CommandHandler
            arguments:
                - '@{$moduleName}.{$entityName}.repository.crud'
                - '@doctrine.orm.default_entity_manager'
            tags:
                - name: tactician.handler
                  command: {$ModuleName}\\{$EntityName}\Command\BulkDelete{$EntityName}Command        
        EOT;

        if ($position) {
            $services .= <<<EOT

            {$moduleName}.{$entityName}.command_handler.update_{$entityName}_position_handler:
                class: {$ModuleName}\\{$EntityName}\CommandHandler\Update{$EntityName}PositionCommandHandler
                arguments:
                    - '@{$moduleName}.{$entityName}.repository.crud'
                    - '@doctrine.orm.default_entity_manager'
            EOT;
        }

        if ($status) {
            $services .= <<<EOT

            {$moduleName}.{$entityName}.command_handler.toggle_{$entityName}_status_handler:
                class: {$ModuleName}\\{$EntityName}\CommandHandler\Toggle{$EntityName}StatusCommandHandler
                arguments:
                    - '@{$moduleName}.{$entityName}.repository.crud'
                    - '@doctrine.orm.default_entity_manager'

            {$moduleName}.{$entityName}.command_handler.bulk_enable_{$entityName}_handler:
                class: {$ModuleName}\\{$EntityName}\CommandHandler\BulkEnable{$EntityName}CommandHandler
                arguments:
                    - '@{$moduleName}.{$entityName}.repository.crud'
                    - '@doctrine.orm.default_entity_manager'
            tags:
                - name: tactician.handler
                  command: {$ModuleName}\\{$EntityName}\Command\BulkEnable{$EntityName}Command

            {$moduleName}.{$entityName}.command_handler.bulk_disable_{$entityName}_handler:
                class: {$ModuleName}\\{$EntityName}\CommandHandler\BulkDisable{$EntityName}CommandHandler
                arguments:
                    - '@{$moduleName}.{$entityName}.repository.crud'
                    - '@doctrine.orm.default_entity_manager'
                tags:
                    - name: tactician.handler
                    command: {$ModuleName}\\{$EntityName}\Command\BulkDisable{$EntityName}Command

            {$moduleName}.{$entityName}.query.handler.toggle.{$entityName}:
                class: {$ModuleName}\\{$EntityName}\QueryHandler\Get{$EntityName}StateHandler
                arguments:
                    - '@{$moduleName}.{$entityName}.repository.crud'
                tags:
                    - name: tactician.handler
                    command: {$ModuleName}\\{$EntityName}\Query\Get{$EntityName}State
            EOT;
        }

        return $services;
    }
}
