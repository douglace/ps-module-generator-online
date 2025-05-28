<?php

namespace Dilios\Gcblog\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Config\Definition\Exception\Exception;
use Dilios\Gcblog\Command\BulkEnableCategoryCommand;
use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\Repository\CategoryRepository;

final class BulkEnableCategoryCommandHandler implements BulkEnableCategoryCommandHandlerInterface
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
    public function handle(BulkEnableCategoryCommand $command)
    {
        try {
            foreach ($command->getCategoryIds() as $categoryId) {

                $entity = $this->repository->findOneBy([
                    'id' => $categoryId->getValue()
                ]);

                if (!$entity) {
                    throw new InvalidCategoryIdException(sprintf('category object with id "%s" has not been found for enabling status.', $categoryId->getValue()));
                }

                $entity->setActive(true);
                $this->entityManager->merge($entity);
                $this->entityManager->flush();
            }
        } catch (Exception $e) {
            throw new InvalidCategoryIdException('Unexpected error occurred when handling bulk enabling category', 0, $e);
        }
    }
}
