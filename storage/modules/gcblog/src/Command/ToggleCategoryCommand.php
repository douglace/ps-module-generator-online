<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\Command\EspritPressIdentifierCommandInterface;
use Dilios\Gcblog\Exception\CannotToggleEspritPressException;
use Dilios\Gcblog\Exception\InvalidEspritPressIdException;
use Dilios\Gcblog\ValueObject\EspritPressId;

final class ToggleCategoryCommand implements CategoryIdentifierCommandInterface
{
    use CategoryIdentifierCommandTrait;

    /**
     * @var boolean
     */
    private $active;

    /**
     * @param CategoryId|int $categoryId
     * @throws InvalidCategoryIdException
     * @throws CannotToggleCategoryException
     */
    public function __construct($categoryId, $active)
    {
        if(is_int($categoryId)) {
            $categoryId = new CategoryId($categoryId);
        } elseif (!($categoryId instanceof CategoryId)) {
            throw new CannotToggleCategoryException("The category Id is invalid");
        }
        $this->categoryId = $categoryId;
        $this->active = $active;
    }

    /**
     * Get the value of active
     */
    public function getActive()
    {
        return $this->active;
    }

    /**
     * Set the value of active
     */
    public function setActive($active): self
    {
        $this->active = $active;

        return $this;
    }
}