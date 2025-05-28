<?php

namespace Dilios\Gcblog\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Dilios\Gcblog\Command\ToggleCategoryCommand;
use Dilios\Gcblog\Exception\CannotDeleteCategoryException;
use Dilios\Gcblog\Exception\CannotToggleCategoryException;
use Dilios\Gcblog\Repository\CategoryRepository;

final class ToggleCategoryCommandHandler implements ToggleCategoryCommandHandlerInterface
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
     * @throws CannotToggleCategoryException
     */
    public function handle(ToggleCategoryCommand $command)
    {
        try {
            $entity = $this->repository->findOneBy([
                'id' => $command->getCategoryId()->getValue()
            ]);

            if ($entity) {
                $entity->setActive($command->getActive());
                $this->entityManager->merge($entity);
                $this->entityManager->flush();
                return $command->getCategoryId();
            } else {
                throw new CannotToggleCategoryException("Unable to find category");
            }
        } catch (\Exception $e) {
            throw new CannotToggleCategoryException('An error occured durring toggle category id state');
        }
    }
}
