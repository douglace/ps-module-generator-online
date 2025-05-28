<?php

namespace Dilios\Gcblog\Query;

use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\ValueObject\CategoryId;

class GetCategoryState
{
    /**
     * @var CategoryId
     */
    private $categoryId;

    /**
     * @param int $categoryId
     * @throws InvalidCategoryIdException
     */
    public function __construct($categoryId)
    {
        $this->categoryId = new CategoryId($categoryId);
    }

    /**
     * @return CategoryId
     */
    public function getCategoryId(): CategoryId
    {
        return $this->categoryId;
    }
}
