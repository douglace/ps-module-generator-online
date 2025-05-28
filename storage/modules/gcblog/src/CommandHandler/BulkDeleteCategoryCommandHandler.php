<?php

namespace Dilios\Gcblog\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Config\Definition\Exception\Exception;
use Dilios\Gcblog\Command\BulkDeleteCategoryCommand;
use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\Repository\CategoryRepository;

final class BulkDeleteCategoryCommandHandler implements BulkDeleteCategoryCommandHandlerInterface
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
    public function handle(BulkDeleteCategoryCommand $command)
    {
        try {
            foreach ($command->getCategoryIds() as $categoryId) {

                $entity = $this->repository->findOneBy([
                    'id' => $categoryId->getValue()
                ]);

                if (!$entity) {
                    throw new InvalidCategoryIdException(sprintf('category object with id "%s" has not been found for delete.', $categoryId->getValue()));
                }

                $this->entityManager->remove($entity);
                $this->entityManager->flush();
            }
        } catch (Exception $e) {
            throw new InvalidCategoryIdException('Unexpected error occurred when handling bulk Delete category', 0, $e);
        }
    }
}
