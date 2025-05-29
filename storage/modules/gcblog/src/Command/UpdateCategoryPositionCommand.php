<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\Command\CategoryIdentifierCommandInterface;
use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\ValueObject\CategoryId;

final class UpdateCategoryPositionCommand
{

    /**
     * @var array
     */
    private $data;

    /**
     * @param array $data
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function setData(array $data): UpdateCategoryPositionCommand
    {
        $this->data = $data;
        return $this;
    }
}