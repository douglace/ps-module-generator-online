<?php

namespace Yateo\Yatepress\ValueObject;

use Yateo\Yatepress\Exception\InvalidPressIdException;

final class PressId
{
    /**
     * @var int
     */
    private $pressId;

    /**
     * @param int $pressId
     * @throws InvalidPressIdException
     */
    public function __construct(int $pressId)
    {
        $this->assertIsGreaterThanZero($pressId);
        $this->pressId = $pressId;
    }

    /**
     * @return int
     */
    public function getValue(): int
    {
        return $this->pressId;
    }

    /**
     * @param int $pressId
     * @return void
     * @throws InvalidPressIdException
     */
    private function assertIsGreaterThanZero(int $pressId): void
    {
        if (0 >= $pressId) {
            throw new InvalidPressIdException(
                sprintf(
                    'Press id %s is invalid. Press id must be number that is greater than zero.',
                    var_export($pressId, true)
                )
            );
        }
    }
}
