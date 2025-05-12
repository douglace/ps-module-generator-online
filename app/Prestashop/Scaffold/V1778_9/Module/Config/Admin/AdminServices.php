<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Config\Admin;

use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Query\Query;
use App\Prestashop\Stub;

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
        $var = <<<EOT
        # GRID
        esprit.press.grid.definition.factory:
            public: true
            class : 'Yateo\EspritPress\Grid\Definition\Factory\EspritPressDefinitionFactory'
            parent: 'prestashop.core.grid.definition.factory.abstract_grid_definition'
        
        esprit.press.grid.query_builder:
            class: 'Yateo\EspritPress\Grid\Query\EspritPressQueryBuilder'
            parent: 'prestashop.core.grid.abstract_query_builder'
            public: true
            arguments:
            - '@prestashop.core.query.doctrine_search_criteria_applicator'
            - "@=service('prestashop.adapter.legacy.context').getContext().language.id"
            - '@prestashop.core.grid.query.filter.doctrine_filter_applicator'

        esprit.press.grid.data.factory:
            class: '%prestashop.core.grid.data.factory.doctrine_grid_data_factory%'
            arguments:
            - '@esprit.press.grid.query_builder'
            - '@prestashop.core.hook.dispatcher'
            - '@prestashop.core.grid.query.doctrine_query_parser'
            - 'EspritPress'

        esprit.press.grid.data.factory.decorator:
            class: 'Yateo\EspritPress\Grid\Data\Factory\EspritPressGridDataFactory'
            arguments:
            - '@esprit.press.grid.data.factory'
            - '@esprit.press.adapter.logo_thumbnail_provider'

        esprit.press.grid.grid_factory:
            class: 'PrestaShop\PrestaShop\Core\Grid\GridFactory'
            arguments:
            - '@esprit.press.grid.definition.factory'
            - '@esprit.press.grid.data.factory.decorator'
            - '@prestashop.core.grid.filter.form_factory'
            - '@prestashop.core.hook.dispatcher'

        # IMAGE PROVIDER

        esprit.press.adapter.logo_thumbnail_provider:
            class: 'Yateo\EspritPress\Adapter\LogoThumbnailProvider'
            arguments:
            - '@prestashop.core.image.parser.image_tag_source_parser'

        # FORM TYPE

        esprit.press.type.crud:
            class: 'Yateo\EspritPress\Form\Type\EspritPressType'
            parent: 'form.type.translatable.aware'
            public: true
            arguments:
            - '@esprit.press.repository.crud'
            - '@=service("prestashop.adapter.data_provider.currency").getDefaultCurrency()'
            tags:
            - { name: form.type }

        esprit.press.type.crud.configuration:
            class: 'Yateo\EspritPress\Form\Type\ConfigurationType'
            parent: 'form.type.translatable.aware'
            public: true
            tags:
            - { name: form.type }

        # FORM

        esprit.press.form.identifiable.object.builder:
            class: 'PrestaShop\PrestaShop\Core\Form\IdentifiableObject\Builder\FormBuilder'
            factory: 'prestashop.core.form.builder.form_builder_factory:create'
            arguments:
            - 'Yateo\EspritPress\Form\Type\EspritPressType'
            - '@esprit.press.form.identifiable_object.data.provider'

        esprit.press.form.identifiable_object.data.provider:
            class: 'Yateo\EspritPress\Form\Provider\EspritPressFormDataProvider'
            arguments:
            - '@esprit.press.repository.crud'

        # FORM CONFIGURATION

        esprit.press.form.configuration_data_handler:
            class: 'PrestaShop\PrestaShop\Core\Form\Handler'
            arguments:
            - '@form.factory'
            - '@prestashop.core.hook.dispatcher'
            - '@esprit.press.form.configuration_data_provider'
            - 'Yateo\EspritPress\Form\Type\ConfigurationType'
            - 'Configuration'

        esprit.press.form.configuration_data_provider:
            class: 'Yateo\EspritPress\Form\Provider\ConfigurationFormDataProvider'
            arguments:
            - '@esprit.press.form.configuration'

        esprit.press.form.configuration:
            class: Yateo\EspritPress\Form\Data\ConfigurationFormData
            arguments: [ '@prestashop.adapter.legacy.configuration' ]

        # COMMAND HANDLER

        esprit.press.command.builder.crud:
            class: 'Yateo\EspritPress\CommandBuilder\EspritPressCommandBuilder'

        esprit.press.form.identifiable.object.data.handler:
            class: 'Yateo\EspritPress\Form\DataHandler\EspritPressFormDataHandler'
            arguments:
            - '@prestashop.core.command_bus'
            - '@esprit.press.command.builder.crud'

        esprit.press.form.identifiable.object.handler:
            class: 'PrestaShop\PrestaShop\Core\Form\IdentifiableObject\Handler\FormHandler'
            factory: 'prestashop.core.form.identifiable_object.handler.form_handler_factory:create'
            arguments:
            - '@esprit.press.form.identifiable.object.data.handler'

        esprit.press.command.handler.add_esprit_press:
            class: 'Yateo\EspritPress\CommandHandler\AddEspritPressCommandHandler'
            arguments:
            - '@prestashop.core.admin.lang.repository'
            - '@esprit.press.repository.crud'
            - '@doctrine.orm.default_entity_manager'
            tags:
            - { name: 'tactician.handler', command: 'Yateo\EspritPress\Command\AddEspritPressCommand' }

        esprit.press.command.handler.edit_esprit_press:
            class: 'Yateo\EspritPress\CommandHandler\EditEspritPressCommandHandler'
            arguments:
            - '@prestashop.core.admin.lang.repository'
            - '@esprit.press.repository.crud'
            - '@doctrine.orm.default_entity_manager'
            tags:
            - { name: 'tactician.handler', command: 'Yateo\EspritPress\Command\EditEspritPressCommand' }

        esprit.press.command.handler.delete_esprit_press:
            class: 'Yateo\EspritPress\CommandHandler\DeleteEspritPressCommandHandler'
            arguments:
            - '@esprit.press.repository.crud'
            - '@doctrine.orm.default_entity_manager'
            tags:
            - { name: 'tactician.handler', command: 'Yateo\EspritPress\Command\DeleteEspritPressCommand' }

        esprit.press.command_handler.bulk_delete_esprit_press_handler:
            class: Yateo\EspritPress\CommandHandler\BulkDeleteEspritPressCommandHandler
            arguments:
            - '@esprit.press.repository.crud'
            - '@doctrine.orm.default_entity_manager'
            tags:
            - name: tactician.handler
                command: Yateo\EspritPress\Command\BulkDeleteEspritPressCommand

        esprit.press.command.handler.toggle_esprit_press:
            class: 'Yateo\EspritPress\CommandHandler\ToggleEspritPressCommandHandler'
            arguments:
            - '@esprit.press.repository.crud'
            - '@doctrine.orm.default_entity_manager'
            tags:
            - { name: 'tactician.handler', command: 'Yateo\EspritPress\Command\ToggleEspritPressCommand' }

        esprit.press.command.handler.toggle_show_home_esprit_press:
            class: 'Yateo\EspritPress\CommandHandler\ToggleShowHomeEspritPressCommandHandler'
            arguments:
            - '@esprit.press.repository.crud'
            - '@doctrine.orm.default_entity_manager'
            tags:
            - { name: 'tactician.handler', command: 'Yateo\EspritPress\Command\ToggleShowHomeEspritPressCommand' }

        esprit.press.command_handler.bulk_enable_esprit_press_handler:
            class: Yateo\EspritPress\CommandHandler\BulkEnableEspritPressCommandHandler
            arguments:
            - '@esprit.press.repository.crud'
            - '@doctrine.orm.default_entity_manager'
            tags:
            - name: tactician.handler
                command: Yateo\EspritPress\Command\BulkEnableEspritPressCommand

        esprit.press.command_handler.bulk_disable_esprit_press_handler:
            class: Yateo\EspritPress\CommandHandler\BulkDisableEspritPressCommandHandler
            arguments:
            - '@esprit.press.repository.crud'
            - '@doctrine.orm.default_entity_manager'
            tags:
            - name: tactician.handler
                command: Yateo\EspritPress\Command\BulkDisableEspritPressCommand

        esprit.press.command_handler.update_esprit_press_position_handler:
            class: Yateo\EspritPress\CommandHandler\UpdateEspritPressPositionCommandHandler
            arguments:
            - '@esprit.press.repository.crud'
            - '@doctrine.orm.default_entity_manager'
            tags:
            - name: tactician.handler
                command: Yateo\EspritPress\Command\UpdateEspritPressPositionCommand

        # Query handler

        esprit.press.query.handler.toggle.esprit_press:
            class: Yateo\EspritPress\QueryHandler\GetEspritPressStateHandler
            arguments:
            - '@esprit.press.repository.crud'
            tags:
            - name: tactician.handler
                command: Yateo\EspritPress\Query\GetEspritPressState

        esprit.press.query.handler.toggle.show_home.esprit_press:
            class: Yateo\EspritPress\QueryHandler\GetShowHomeEspritPressStateHandler
            arguments:
            - '@esprit.press.repository.crud'
            tags:
            - name: tactician.handler
                command: Yateo\EspritPress\Query\GetShowHomeEspritPressState
        EOT;


        return [
            "adminServices" => $var,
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
}
