<?php

namespace Yateo\Yatepress\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Config\Definition\Exception\Exception;
use Yateo\Yatepress\Command\BulkDeletePressCommand;
use Yateo\Yatepress\Exception\InvalidPressIdException;
use Yateo\Yatepress\Repository\PressRepository;

final class BulkDeletePressCommandHandler implements BulkDeletePressCommandHandlerInterface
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
    public function handle(BulkDeletePressCommand $command)
    {
        try {
            foreach ($command->getPressIds() as $pressId) {

                $entity = $this->repository->findOneBy([
                    'id' => $pressId->getValue()
                ]);

                if (!$entity) {
                    throw new InvalidPressIdException(sprintf('press object with id "%s" has not been found for delete.', $pressId->getValue()));
                }

                $this->entityManager->remove($entity);
                $this->entityManager->flush();
            }
        } catch (Exception $e) {
            throw new InvalidPressIdException('Unexpected error occurred when handling bulk Delete press', 0, $e);
        }
    }
}
