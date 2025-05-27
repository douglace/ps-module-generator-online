<?php

namespace Yateo\Yatepress\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Config\Definition\Exception\Exception;
use Yateo\Yatepress\Command\BulkEnablePressCommand;
use Yateo\Yatepress\Exception\InvalidPressIdException;
use Yateo\Yatepress\Repository\PressRepository;

final class BulkEnablePressCommandHandler implements BulkEnablePressCommandHandlerInterface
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
    public function handle(BulkEnablePressCommand $command)
    {
        try {
            foreach ($command->getPressIds() as $pressId) {

                $entity = $this->repository->findOneBy([
                    'id' => $pressId->getValue()
                ]);

                if (!$entity) {
                    throw new InvalidPressIdException(sprintf('press object with id "%s" has not been found for enabling status.', $pressId->getValue()));
                }

                $entity->setActive(true);
                $this->entityManager->merge($entity);
                $this->entityManager->flush();
            }
        } catch (Exception $e) {
            throw new InvalidPressIdException('Unexpected error occurred when handling bulk enabling press', 0, $e);
        }
    }
}
