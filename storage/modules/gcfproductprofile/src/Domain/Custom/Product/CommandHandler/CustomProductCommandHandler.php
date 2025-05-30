<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Domain\Custom\Product\CommandHandler;

use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;
use Dilios\Gcfproductprofile\Domain\Custom\Product\Command\CustomProductCommandInterface;
use Dilios\Gcfproductprofile\Entity\CustomProductGcfproductprofile;
use Dilios\Gcfproductprofile\Exception\CannotSaveCustomProductFieldException;
use Dilios\Gcfproductprofile\Repository\CustomProductRepository;
use Doctrine\ORM\EntityManagerInterface;

final class CustomProductCommandHandler implements CustomProductCommandHandlerInterface
{

    /**
     * @var CustomProductRepository
     */
    public $repository;

    /**
     * @var EntityManagerInterface
     */
    public $entityManager;

    /**
     * @param CustomProductRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        CustomProductRepository $repository,
        EntityManagerInterface $entityManager
    )
    {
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
            $entity = $this->repository->findOneBy(['productId' => $command->getProductId()->getValue()]);
            if (!$entity) {
                $entity = new CustomProductGcfproductprofile();
            }

            $entity->setProductId($command->getProductId()->getValue());
            $entity->setFruite($command->getFruite());
            $entity->setFrais($command->getFrais());
            $entity->setLeger($command->getLeger());
            $entity->setSec($command->getSec());
            $entity->setTitle($command->getTitle());
            $entity->setDescription($command->getDescription());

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