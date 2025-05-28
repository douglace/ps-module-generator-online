<?php

namespace Dilios\Gcblog\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Dilios\Gcblog\Command\DeleteCategoryCommand;
use Dilios\Gcblog\Exception\CannotDeleteCategoryException;
use Dilios\Gcblog\Repository\CategoryRepository;

final class DeleteCategoryCommandHandler implements DeleteCategoryCommandHandlerInterface
{
    /**
     * @var CategoryRepository
     */
    public $repository;

    /**
     * @var EntityManagerInterface
     */
    public $entityManager;

    /**
     * @param CategoryRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        CategoryRepository  $repository,
        EntityManagerInterface $entityManager
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @throws CannotDeleteCategoryException
     */
    public function handle(DeleteCategoryCommand $command)
    {
        try {
            $entity = $this->repository->findOneBy([
                'id' => $command->getCategoryId()->getValue()
            ]);
            if ($entity) {
                $this->entityManager->remove($entity);
                $this->entityManager->flush();
            }

            return true;
        } catch (\Exception $e) {
            throw new CannotDeleteCategoryException('An error occured durring delete category');
        }
    }
}
