<?php

namespace Yateo\Yatepress\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Config\Definition\Exception\Exception;
use Yateo\Yatepress\Command\BulkDisablePressCommand;
use Yateo\Yatepress\Exception\InvalidPressIdException;
use Yateo\Yatepress\Repository\PressRepository;

final class BulkDisablePressCommandHandler implements BulkDisablePressCommandHandlerInterface
{

    /**
     * @param PressRepository
     */
    private $repository;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(
        PressRepository  $repository,
        EntityManagerInterface $entityManager
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }


    /**
     * @throws InvalidPressIdException
     */
    public function handle(BulkDisablePressCommand $command)
    {
        try {
            foreach ($command->getPressIds() as $pressId) {

                $entity = $this->repository->findOneBy([
                    'id' => $pressId->getValue()
                ]);

                if (!$entity) {
                    throw new InvalidPressIdException(sprintf('press object with id "%s" has not been found for Disabling status.', $pressId->getValue()));
                }

                $entity->setActive(false);
                $this->entityManager->merge($entity);
                $this->entityManager->flush();
            }
        } catch (Exception $e) {
            throw new InvalidPressIdException('Unexpected error occurred when handling bulk Disable press', 0, $e);
        }
    }
}
