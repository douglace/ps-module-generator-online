<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Hook;

use PrestaShop\PrestaShop\Core\Domain\Product\Exception\ProductConstraintException;
use Dilios\Gcfproductprofile\Domain\Custom\Product\Command\CustomProductCommand;
use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;
use PrestaShop\PrestaShop\Core\CommandBus\CommandBusInterface;

final class ActionAfterUpdateProductFormHandler extends AbstractHook
{
    /**
     * @throws ProductConstraintException
     */
    public function run()
    {
        $form_data = $this->getParam("form_data");
        $data = $form_data['custom_tab'];

        if (empty($data)) {
            return;
        }
        $productId = new ProductId($form_data['id']);
        $command = new CustomProductCommand();
        $command->setProductId($productId);
        $command->setFruite(!empty($data['fruite']) ? (int)$data['fruite'] : null ?? null);
        $command->setFrais(!empty($data['frais']) ? (int)$data['frais'] : null ?? null);
        $command->setLeger(!empty($data['leger']) ? (int)$data['leger'] : null ?? null);
        $command->setSec(!empty($data['sec']) ? (int)$data['sec'] : null ?? null);
        $command->setTitle(!empty($data['title']) ? (array)$data['title'] : null ?? null);
        $command->setDescription(!empty($data['description']) ? (array)$data['description'] : null ?? null);

        /**
         * @var CommandBusInterface $bus
         */
        $bus = $this->getModule()->get('prestashop.core.command_bus');
        $res = $bus->handle($command);
    }

}