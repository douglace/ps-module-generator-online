<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Form\Modifier;

use Dilios\Gcfproductprofile\Entity\CustomProductGcfproductprofile;
use Dilios\Gcfproductprofile\Repository\CustomProductRepository;
use Dilios\Gcfproductprofile\Form\Type\CustomProductTabType;
use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;
use PrestaShopBundle\Form\FormBuilderModifier;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use \Context;

final class ProductFormModifier
{
    /**
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * @var FormBuilderModifier
     */
    private $formBuilderModifier;

    /**
     * @var CustomProductRepository
     */
    private $productRepository;

    public function __construct(
      TranslatorInterface $translator,
      FormBuilderModifier $formBuilderModifier,
      CustomProductRepository $productRepository
    ) {
        $this->translator = $translator;
        $this->productRepository = $productRepository;
        $this->formBuilderModifier = $formBuilderModifier;
    }

    public function modify(
        ?ProductId $productId,
        FormBuilderInterface $productFormBuilder
    ): void {
        $idValue = $productId ? $productId->getValue() : null;
        $shopId = Context::getContext()->shop->id;

        $entity = $this->productRepository->findOneBy([
            'productId' => $idValue,
            'shopId' => $shopId,

        ]);
        if ($entity)
            $entity->getCustomProductLangs()->initialize();

        $this->modifyCustomTab($productFormBuilder, $this->formatData($entity));
    }

    public function formatData($entity)
    {
        if (!$entity) return [];
        $newData = [];

        $newData['fruite'] = $entity->getFruite();
        $newData['frais'] = $entity->getFrais();
        $newData['leger'] = $entity->getLeger();
        $newData['sec'] = $entity->getSec();
        // Champ multilingue : title
        foreach ($entity->getCustomProductLangs() as $langEntity) {
            $newData['title'][$langEntity->getLang()->getId()] = $langEntity->getTitle();
        }
        // Champ multilingue : description
        foreach ($entity->getCustomProductLangs() as $langEntity) {
            $newData['description'][$langEntity->getLang()->getId()] = $langEntity->getDescription();
        }

        return $newData;
    }




    /**
     * @param FormBuilderInterface $productFormBuilder
     * @param array $data
     * @return void
     */
    private function modifyCustomTab(FormBuilderInterface $productFormBuilder, $data): void
    {
        $descriptionTabFormBuilder = $productFormBuilder->get('description');

        $this->formBuilderModifier->addAfter(
            $productFormBuilder,
            "options",
            "custom_tab",
            CustomProductTabType::class,
            [
                'data' => $data,
            ]
        );
    }
}