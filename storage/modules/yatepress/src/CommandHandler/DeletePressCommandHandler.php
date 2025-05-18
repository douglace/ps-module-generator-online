<?php

namespace Yateo\Yatepress\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Yateo\Yatepress\Command\DeletePressCommand;
use Yateo\Yatepress\Exception\CannotDeletePressException;
use Yateo\Yatepress\Repository\PressRepository;

final class DeletePressCommandHandler implements DeletePressCommandHandlerInterface
{
    /**
     * @var PressRepository
     */
    public $repository;

    /**
     * @var EntityManagerInterface
     */
    public $entityManager;

    /**
     * @param PressRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        PressRepository  $repository,
        EntityManagerInterface $entityManager
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @throws CannotDeletePressException
     */
    public function handle(DeletePressCommand $command)
    {
        try {
            $entity = $this->repository->findOneBy([
                'id' => $command->getPressId()->getValue()
            ]);
            if ($entity) {
                $this->entityManager->remove($entity);
                $this->entityManager->flush();
            }

            return true;
        } catch (\Exception $e) {
            throw new CannotDeletePressException('An error occured durring delete press');
        }
    }
}
