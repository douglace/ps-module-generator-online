<?php

namespace Dilios\Gcblog\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Dilios\Gcblog\Command\UpdateCategoryPositionCommand;
use Dilios\Gcblog\Exception\CannotDeleteCategoryException;
use Dilios\Gcblog\Exception\CannotUpdateCategoryException;
use Dilios\Gcblog\Exception\CannotUpdateCategoryPositionException;
use Dilios\Gcblog\Repository\CategoryRepository;

final class UpdateCategoryPositionCommandHandler implements UpdateCategoryPositionCommandHandlerInterface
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
     * @throws CannotUpdateCategoryPositionException
     */
    public function handle(UpdateCategoryPositionCommand $command)
    {
        try {
            $this->repository->updatePositions($command->getData());
        } catch (\Exception $e) {
            throw new CannotUpdateCategoryPositionException('An error occured durring update Category position');
        }
    }
}
