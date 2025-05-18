<?php

namespace Yateo\Yatepress\Command;

use Yateo\Yatepress\Exception\InvalidPressIdException;
use Yateo\Yatepress\Exception\InvalidBulkPressException;
use Yateo\Yatepress\ValueObject\PressId;

abstract class AbstractBulkPressCommand
{
    /**
     * @var PressId[]
     */
    private $pressIds;

    /**
     * @param int[] $pressIds
     *
     * @throws InvalidBulkPressException
     * @throws InvalidPressIdException
     */
    public function __construct(array $pressIds)
    {
        if ($this->assertIsEmptyOrContainsNonIntegerValues($pressIds)) {
            throw new InvalidBulkPressException('Missing press data or array contains non integer values for bulk enabling');
        }

        $this->setPressIds($pressIds);
    }

    /**
    * @return PressId[]
     */
    public function getPressIds(): array
    {
        return $this->pressIds;
    }

    /**
     * @param int[] $pressIds
     *
     * @throws InvalidPressIdException
     */
    private function setPressIds(array $pressIds): void
    {
        foreach ($pressIds as $id) {
            $this->pressIds[] = new PressId($id);
        }
    }

    /**
     * @param array $ids
     *
     * @return bool
     */
    protected function assertIsEmptyOrContainsNonIntegerValues(array $ids): bool
    {
        return empty($ids) || $ids !== array_filter($ids, 'is_int');
    }
}