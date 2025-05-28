<?php

namespace Dilios\Gcblog\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Config\Definition\Exception\Exception;
use Dilios\Gcblog\Command\BulkDisableCategoryCommand;
use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\Repository\CategoryRepository;

final class BulkDisableCategoryCommandHandler implements BulkDisableCategoryCommandHandlerInterface
{

    /**
     * @param CategoryRepository
     */
    private $repository;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(
        CategoryRepository  $repository,
        EntityManagerInterface $entityManager
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }


    /**
     * @throws InvalidCategoryIdException
     */
    public function handle(BulkDisableCategoryCommand $command)
    {
        try {
            foreach ($command->getCategoryIds() as $categoryId) {

                $entity = $this->repository->findOneBy([
                    'id' => $categoryId->getValue()
                ]);

                if (!$entity) {
                    throw new InvalidCategoryIdException(sprintf('category object with id "%s" has not been found for Disabling status.', $categoryId->getValue()));
                }

                $entity->setActive(false);
                $this->entityManager->merge($entity);
                $this->entityManager->flush();
            }
        } catch (Exception $e) {
            throw new InvalidCategoryIdException('Unexpected error occurred when handling bulk Disable category', 0, $e);
        }
    }
}
