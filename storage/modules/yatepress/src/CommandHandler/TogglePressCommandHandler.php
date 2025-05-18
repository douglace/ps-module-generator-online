<?php

namespace Yateo\Yatepress\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Yateo\Yatepress\Command\TogglePressCommand;
use Yateo\Yatepress\Exception\CannotDeletePressException;
use Yateo\Yatepress\Exception\CannotTogglePressException;
use Yateo\Yatepress\Repository\PressRepository;

final class TogglePressCommandHandler implements TogglePressCommandHandlerInterface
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
     * @throws CannotTogglePressException
     */
    public function handle(TogglePressCommand $command)
    {
        try {
            $entity = $this->repository->findOneBy([
                'id' => $command->getPressId()->getValue()
            ]);

            if ($entity) {
                $entity->setActive($command->getActive());
                $this->entityManager->merge($entity);
                $this->entityManager->flush();
                return $command->getPressId();
            } else {
                throw new CannotTogglePressException("Unable to find press");
            }
        } catch (\Exception $e) {
            throw new CannotTogglePressException('An error occured durring toggle press id state');
        }
    }
}
