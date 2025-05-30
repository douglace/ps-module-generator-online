<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Hook;

use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\GridDefinitionInterface;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollectionInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;

final class ActionProductGridDefinitionModifier extends AbstractHook
{

    public function run()
    {
        /**
         * @var GridDefinitionInterface $definition
         */
        $definition = $this->getParam("definition");

        /**
         * @var ColumnCollection $columns
         */
        $columns = $definition->getColumns();

        $filters = $definition->getFilters();

        $this->manageColumns($columns);
        $this->manageFilters($filters);
    }

    protected function manageColumns(ColumnCollection $columns): void
    {
        // $supplier = (new DataColumn('warehouse_stock'))
        //     ->setName($this->getModule()->getTranslator()->trans('Qty warehouse', [], 'Modules.Diliosproductsgridexample.Admin'))
        //     ->setOptions([
        //         'field' => 'warehouse_stock',
        //     ]);

        //$columns->addAfter("image", $supplier);

        $columnfruite = (new DataColumn('fruite'))
            ->setName($this->getModule()->getTranslator()->trans('Fruite', [], 'Modules.Gcfproductprofile.Admin'))
            ->setOptions([
                'field' => 'fruite',
            ]);

        // $columns->addAfter("image", $columnfruite);

        $columnfrais = (new DataColumn('frais'))
            ->setName($this->getModule()->getTranslator()->trans('Frais', [], 'Modules.Gcfproductprofile.Admin'))
            ->setOptions([
                'field' => 'frais',
            ]);

        // $columns->addAfter("image", $columnfrais);

        $columnleger = (new DataColumn('leger'))
            ->setName($this->getModule()->getTranslator()->trans('Leger', [], 'Modules.Gcfproductprofile.Admin'))
            ->setOptions([
                'field' => 'leger',
            ]);

        // $columns->addAfter("image", $columnleger);

        $columnsec = (new DataColumn('sec'))
            ->setName($this->getModule()->getTranslator()->trans('Sec', [], 'Modules.Gcfproductprofile.Admin'))
            ->setOptions([
                'field' => 'sec',
            ]);

        // $columns->addAfter("image", $columnsec);

        $columntitle = (new DataColumn('title'))
            ->setName($this->getModule()->getTranslator()->trans('Title', [], 'Modules.Gcfproductprofile.Admin'))
            ->setOptions([
                'field' => 'title',
            ]);

        // $columns->addAfter("image", $columntitle);
    }

    protected function manageFilters(FilterCollectionInterface $filters): void
    {
        // $supplierFilter = (new Filter('warehouse_stock', TextType::class))
        //     ->setTypeOptions([
        //         'required' => false,
        //         'attr' => [
        //             'placeholder' => $this->trans('Quantité en entrepot', [], 'Admin.Global'),
        //         ],
        //     ])
        //     ->setAssociatedColumn('warehouse_stock')
        // ;
        // $filters->add($supplierFilter);

        $filterfruite = (new Filter('fruite', TextType::class))
            ->setTypeOptions([
                'required' => false,
                'attr' => [
                    'placeholder' => $this->trans('Fruite', [], 'Admin.Global'),
                ],
            ])
            ->setAssociatedColumn('fruite');

        // $filters->add($filterfruite);

        $filterfrais = (new Filter('frais', TextType::class))
            ->setTypeOptions([
                'required' => false,
                'attr' => [
                    'placeholder' => $this->trans('Frais', [], 'Admin.Global'),
                ],
            ])
            ->setAssociatedColumn('frais');

        // $filters->add($filterfrais);

        $filterleger = (new Filter('leger', TextType::class))
            ->setTypeOptions([
                'required' => false,
                'attr' => [
                    'placeholder' => $this->trans('Leger', [], 'Admin.Global'),
                ],
            ])
            ->setAssociatedColumn('leger');

        // $filters->add($filterleger);

        $filtersec = (new Filter('sec', TextType::class))
            ->setTypeOptions([
                'required' => false,
                'attr' => [
                    'placeholder' => $this->trans('Sec', [], 'Admin.Global'),
                ],
            ])
            ->setAssociatedColumn('sec');

        // $filters->add($filtersec);

        $filtertitle = (new Filter('title', TextType::class))
            ->setTypeOptions([
                'required' => false,
                'attr' => [
                    'placeholder' => $this->trans('Title', [], 'Admin.Global'),
                ],
            ])
            ->setAssociatedColumn('title');

        // $filters->add($filtertitle);
    }
}