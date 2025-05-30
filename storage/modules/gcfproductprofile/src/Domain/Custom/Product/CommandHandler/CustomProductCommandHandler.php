<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Domain\Custom\Product\CommandHandler;


use PrestaShopBundle\Entity\Repository\LangRepository;
use Dilios\Gcfproductprofile\Entity\CustomProductGcfproductprofileLang;

use Dilios\Gcfproductprofile\Domain\Custom\Product\Command\CustomProductCommandInterface;
use Dilios\Gcfproductprofile\Entity\CustomProductGcfproductprofile;
use Dilios\Gcfproductprofile\Exception\CannotSaveCustomProductFieldException;
use Dilios\Gcfproductprofile\Repository\CustomProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use \Context;

final class CustomProductCommandHandler implements CustomProductCommandHandlerInterface
{


    /**
     * @var LangRepository
     */
    public $langRepository;

    /**
     * @var CustomProductRepository
     */
    public $repository;

    /**
     * @var EntityManagerInterface
     */
    public $entityManager;

    /**

     * @param LangRepository $langRepository

     * @param CustomProductRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(

        LangRepository $langRepository, 

        CustomProductRepository $repository,
        EntityManagerInterface $entityManager
    )
    {

        $this->langRepository = $langRepository;

        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @param CustomProductCommandInterface $command
     * @return int
     * @throws CannotSaveCustomProductFieldException
     */
    public function handle(CustomProductCommandInterface $command): int
    {
        try {
            $shopId = Context::getContext()->shop->id;

            $entity = $this->repository->findOneBy([
                'productId' => $command->getProductId()->getValue(),
                'shopId' => $shopId,

            ]);
            if (!$entity) {
                $entity = new CustomProductGcfproductprofile();
            }

            $entity->setProductId($command->getProductId()->getValue());
            $entity->setShopId($shopId);

            $entity->setFruite($command->getFruite());
            $entity->setFrais($command->getFrais());
            $entity->setLeger($command->getLeger());
            $entity->setSec($command->getSec());


            $languages = $this->langRepository->findAll();

            foreach ($languages as $language) {
                $customProductLang = null;
                foreach ($entity->getCustomProductLangs() as $pl) {
                    if ($pl->getLang()->getId() == $language->getId()) {
                        $customProductLang = $pl;
                        break;
                    }
                }

                if ($customProductLang === null) {
                    $customProductLang = new CustomProductGcfproductprofileLang();
                    $customProductLang->setLang($language);
                }

                $customProductLang->setTitle($command->getTitle()[$language->getId()] ?? '');
                $customProductLang->setDescription($command->getDescription()[$language->getId()] ?? '');

                $entity->addCustomProductLang($customProductLang);
            }

            if ($entity->getId()) {
                $this->entityManager->merge($entity);
            } else {
                $this->entityManager->persist($entity);
            }

            $this->entityManager->flush();
            return $entity->getId();
        } catch (\Exception $e) {
            throw new CannotSaveCustomProductFieldException("An error occurred while saving custom product fields");
        }
    }



}