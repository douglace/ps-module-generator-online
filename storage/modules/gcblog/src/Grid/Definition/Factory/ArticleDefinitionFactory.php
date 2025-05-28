<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Grid\Definition\Factory;

use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Action\Bulk\BulkActionCollection;
use PrestaShop\PrestaShop\Core\Grid\Action\GridActionCollection;
use PrestaShop\PrestaShop\Core\Grid\Action\Row\RowActionCollection;
use PrestaShop\PrestaShop\Core\Grid\Action\Row\Type\LinkRowAction;
use PrestaShop\PrestaShop\Core\Grid\Action\Row\Type\SubmitRowAction;
use PrestaShop\PrestaShop\Core\Grid\Action\Type\LinkGridAction;
use PrestaShop\PrestaShop\Core\Grid\Action\Type\SimpleGridAction;
use PrestaShop\PrestaShop\Core\Grid\Action\Bulk\Type\SubmitBulkAction;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\IdentifierColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ImageColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\PositionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ToggleColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use PrestaShopBundle\Form\Admin\Type\YesAndNoChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\BulkDeleteActionTrait;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\DeleteActionTrait;

final class ArticleDefinitionFactory extends AbstractGridDefinitionFactory
{
    use BulkDeleteActionTrait;
    use DeleteActionTrait;

    const GRID_ID = 'gcblog_article';

    /**
     * {@inheritdoc}
     */
    protected function getId()
    {
        return self::GRID_ID;
    }

    /**
     * {@inheritdoc}
     */
    protected function getName()
    {
        return $this->trans('Mes Article', [], 'Modules.Gcblog.Admin');
    }

    /**
     * {@inheritdoc}
     */
    protected function getColumns()
    {
        $columns = (new ColumnCollection())
            ->add((new IdentifierColumn('article_id'))
                ->setName($this->trans('ID', [], 'Admin.Global'))
                ->setOptions([
                    'identifier_field' => 'article_id',
                    'bulk_field' => 'article_id',
                    'with_bulk_field' => true,
                    'clickable' => false,
                ])
            )
            ->add((new ImageColumn('logo'))
                ->setName($this->trans('Image', [], 'Admin.Global'))
                ->setOptions([
                    'src_field' => 'logo',
                ])
            )

            ->add(
                (new ToggleColumn('active'))
                    ->setName($this->trans('Displayed', [], 'Admin.Global'))
                    ->setOptions([
                        'field' => 'active',
                        'primary_field' => 'article_id',
                        'route' => 'gcblog_article_toggle_status',
                        'route_param_name' => 'articleId',
                    ])
            )

            ->add((new DataColumn('title'))
                ->setName($this->trans('Title', [], 'Admin.Global'))
                ->setOptions([
                    'field' => 'title',
                ])
            )
            ->add((new DataColumn('description'))
                ->setName($this->trans('Description', [], 'Admin.Global'))
                ->setOptions([
                    'field' => 'description',
                ])
            )
            ->add((new DataColumn('description_short'))
                ->setName($this->trans('Description Short', [], 'Admin.Global'))
                ->setOptions([
                    'field' => 'description_short',
                ])
            )

            ->add(
                (new ActionColumn('actions')) 
                ->setName($this->trans('Actions', [], 'Admin.Global')) 
                ->setOptions([ 
                    'actions' => (new RowActionCollection()) 
                    ->add( 
                        (new LinkRowAction('edit')) 
                        ->setName($this->trans('Edit', [], 'Admin.Actions')) 
                        ->setIcon('edit') 
                        ->setOptions([ 
                            'route' => 'gcblog_article_edit',
                            'route_param_name' => 'articleId', 
                            'route_param_field' => 'article_id', 
                            'clickable_row' => true, 
                        ]) 
                    )
                    ->add( 
                        (new SubmitRowAction('delete')) 
                        ->setName($this->trans('Delete', [], 'Admin.Actions')) 
                        ->setIcon('delete') 
                        ->setOptions([ 
                            'route' => 'gcblog_article_delete',
                            'route_param_name' => 'articleId', 
                            'route_param_field' => 'article_id',
                            'confirm_message' => $this->trans( 
                                'Delete selected item?', 
                                [], 
                                'Admin.Notifications.Warning' 
                            ), 
                        ]) 
                    ) 
                ]) 
            ) 
        ;

        return $columns;
    }

    /**
     * {@inheritdoc}
     */
    protected function getGridActions()
    {
        return (new GridActionCollection())
            ->add(
                (new LinkGridAction('export'))
                    ->setName($this->trans('Export', [], 'Admin.Actions'))
                    ->setIcon('cloud_download')
                    ->setOptions([
                        'route' => 'gcblog_article_export',
                    ])
            )
            ->add((new SimpleGridAction('common_refresh_list'))
                ->setName($this->trans('Refresh list', [], 'Admin.Advparameters.Feature'))
                ->setIcon('refresh')
            )
            ->add((new SimpleGridAction('common_show_query'))
                ->setName($this->trans('Show SQL query', [], 'Admin.Actions'))
                ->setIcon('code')
            )
            ->add((new SimpleGridAction('common_export_sql_manager'))
                ->setName($this->trans('Export to SQL Manager', [], 'Admin.Actions'))
                ->setIcon('storage')
            )
            ;
    }

    /**
     * {@inheritdoc}
     */
    protected function getFilters()
    {
        return (new FilterCollection())
            ->add(
                (new Filter('article_id', TextType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => $this->trans('ID', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('article_id')
            )

            ->add(
                (new Filter('title', TextType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => $this->trans('Title', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('title')
            )
            ->add(
                (new Filter('description', TextType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => $this->trans('Description', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('description')
            )
            ->add(
                (new Filter('description_short', TextType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => $this->trans('Description Short', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('description_short')
            )

            ->add(
                (new Filter('active', YesAndNoChoiceType::class))
                    ->setAssociatedColumn('active')
            )

            ->add(
                (new Filter('actions', SearchAndResetType::class))
                    ->setTypeOptions([
                        'reset_route' => 'admin_common_reset_search_by_filter_id',
                        'reset_route_params' => [
                            'filterId' => self::GRID_ID,
                        ],
                        'redirect_route' => 'gcblog_article_search',
                    ])
                    ->setAssociatedColumn('actions')
            )
            ;
    }


    /**
     * {@inheritdoc}
     */
    protected function getBulkActions()
    {
        return (new BulkActionCollection())
            ->add((new SubmitBulkAction('enable_selection'))
                ->setName($this->trans('Enable selection', [], 'Admin.Actions'))
                ->setOptions([
                    'submit_route' => 'gcblog_article_bulk_status_enable',
                ])
            )
            ->add((new SubmitBulkAction('disable_selection'))
                ->setName($this->trans('Disable selection', [], 'Admin.Actions'))
                ->setOptions([
                    'submit_route' => 'gcblog_article_bulk_status_disable',
                ])
            )
            ->add(
                $this->buildBulkDeleteAction('gcblog_article_delete_bulk')
            )
            ;
    }
} 