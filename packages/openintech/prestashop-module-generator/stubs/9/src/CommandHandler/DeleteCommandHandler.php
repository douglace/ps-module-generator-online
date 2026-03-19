<?php

namespace {{ AuthorName }}\Module\{{ ModuleName }}\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use {{ AuthorName }}\Module\{{ ModuleName }}\Command\Delete{{ EntityName }}Command;
use {{ AuthorName }}\Module\{{ ModuleName }}\Exception\CannotDelete{{ EntityName }}Exception;
use {{ AuthorName }}\Module\{{ ModuleName }}\Repository\{{ EntityName }}Repository;
use PrestaShop\PrestaShop\Core\CommandBus\Attributes\AsCommandHandler;

#[AsCommandHandler]
final class Delete{{ EntityName }}CommandHandler implements Delete{{ EntityName }}CommandHandlerInterface
{
    /**
     * @var {{ EntityName }}Repository
     */
    public $repository;

    /**
     * @var EntityManagerInterface
     */
    public $entityManager;

    /**
     * @param {{ EntityName }}Repository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        {{ EntityName }}Repository  $repository,
        EntityManagerInterface $entityManager
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @throws CannotDelete{{ EntityName }}Exception
     */
    public function handle(Delete{{ EntityName }}Command $command)
    {
        try {
            $entity = $this->repository->findOneBy([
                'id' => $command->get{{ EntityName }}Id()->getValue()
            ]);
            if ($entity) {
                $this->entityManager->remove($entity);
                $this->entityManager->flush();
            }

            return true;
        } catch (\Exception $e) {
            throw new CannotDelete{{ EntityName }}Exception('An error occured durring delete {{ entityName }}');
        }
    }
}
