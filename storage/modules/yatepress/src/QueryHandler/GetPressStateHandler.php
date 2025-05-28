<?php

namespace Yateo\Yatepress\QueryHandler;

use Yateo\Yatepress\Exception\InvalidPressIdException;
use Yateo\Yatepress\Query\GetPressState;
use Yateo\Yatepress\Repository\PressRepository;

class GetPressStateHandler implements GetPressStateHandlerInterface
{
    /**
     * @var PressRepository
     */
    private $repository;


    public function __construct(PressRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * {@inheritdoc}
     * @throws InvalidPressIdException
     */
    public function handle(GetPressState $query): bool
    {
        $pressId = $query->getPressId()->getValue();
        $press = $this->repository->findOneBy([
            'id' => $pressId
        ]);

        if ($press->getId() !== $pressId) {
            throw new InvalidPressIdException(sprintf('Press with id "%s" was not found.', $pressId));
        }

        return (bool) $press->getActive();
    }
}
