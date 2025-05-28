<?php

namespace Dilios\Gcblog\ValueObject;

use Dilios\Gcblog\Exception\InvalidCategoryIdException;

final class CategoryId
{
    /**
     * @var int
     */
    private $categoryId;

    /**
     * @param int $categoryId
     * @throws InvalidCategoryIdException
     */
    public function __construct(int $categoryId)
    {
        $this->assertIsGreaterThanZero($categoryId);
        $this->categoryId = $categoryId;
    }

    /**
     * @return int
     */
    public function getValue(): int
    {
        return $this->categoryId;
    }

    /**
     * @param int $categoryId
     * @return void
     * @throws InvalidCategoryIdException
     */
    private function assertIsGreaterThanZero(int $categoryId): void
    {
        if (0 >= $categoryId) {
            throw new InvalidCategoryIdException(
                sprintf(
                    'Category id %s is invalid. Category id must be number that is greater than zero.',
                    var_export($categoryId, true)
                )
            );
        }
    }
}
