<?php

declare(strict_types=1);

namespace {{ AuthorName }}\{{ ModuleName }}\Domain\Custom\CommandHandler;

use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;
use {{ AuthorName }}\{{ ModuleName }}\Domain\Custom\Command\CustomProductCommandInterface;
use {{ AuthorName }}\{{ ModuleName }}\Entity\DpfeProduct;
use {{ AuthorName }}\{{ ModuleName }}\Entity\DpfeProductLang;
use {{ AuthorName }}\{{ ModuleName }}\Exception\CannotSaveCustomProductFieldException;
use {{ AuthorName }}\{{ ModuleName }}\Repository\DpfeProductRepository;
use PrestaShopBundle\Entity\Repository\LangRepository;
use Doctrine\ORM\EntityManagerInterface;

final class CustomProductCommandHandler implements CustomProductCommandHandlerInterface
{

    /**
     * @var DpfeProductRepository
     */
    public $repository;

    /**
     * @var EntityManagerInterface
     */
    public $entityManager;

    /**
     * @param DpfeProductRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        DpfeProductRepository $repository,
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
                $entity = new DpfeProduct();
            }

            $entity->setProductId($command->getProductId()->getValue());
            $entity->setWarehouseStock($command->getWarehouseStock());

            if ($entity->getId()) {
                $this->entityManager->merge($entity);
            } else {
                $this->entityManager->persist($entity);
            }

            $this->entityManager->flush();
            return $entity->getId();
        } catch (CannotSaveCustomProductFieldException $e) {
            throw new CannotSaveCustomProductFieldException("An error occurred while saving custom product fields");
        }
    }



}