<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\Exception\InvalidBulkCategoryException;
use Dilios\Gcblog\ValueObject\CategoryId;

abstract class AbstractBulkCategoryCommand
{
    /**
     * @var CategoryId[]
     */
    private $categoryIds;

    /**
     * @param int[] $categoryIds
     *
     * @throws InvalidBulkCategoryException
     * @throws InvalidCategoryIdException
     */
    public function __construct(array $categoryIds)
    {
        if ($this->assertIsEmptyOrContainsNonIntegerValues($categoryIds)) {
            throw new InvalidBulkCategoryException('Missing category data or array contains non integer values for bulk enabling');
        }

        $this->setCategoryIds($categoryIds);
    }

    /**
    * @return CategoryId[]
     */
    public function getCategoryIds(): array
    {
        return $this->categoryIds;
    }

    /**
     * @param int[] $categoryIds
     *
     * @throws InvalidCategoryIdException
     */
    private function setCategoryIds(array $categoryIds): void
    {
        foreach ($categoryIds as $id) {
            $this->categoryIds[] = new CategoryId($id);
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