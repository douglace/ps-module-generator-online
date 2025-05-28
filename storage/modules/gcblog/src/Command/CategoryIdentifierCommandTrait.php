<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\ValueObject\CategoryId;

trait CategoryIdentifierCommandTrait
{
    /**
     * @var CategoryId
     */
    private $categoryId;

    /**
     * @param CategoryId $categoryId
     * @throws InvalidCategoryIdException
     */
    public function __construct($categoryId)
    {
        if(is_int($categoryId)) {
            $categoryId = new CategoryId($categoryId);
        } elseif (!($categoryId instanceof CategoryId)) {
            throw new InvalidCategoryIdException("The category Id is invalid");
        }
        $this->espritPressId = $espritPressId;
    }

    public function getCategoryId(): CategoryId
    {
        return $this->categoryId;
    }
}