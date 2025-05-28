<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Command;

abstract class AbstractCategoryCommand implements CategoryCommandInterface
{
   
        /**
     * @var string[]
     */
    private $name;

    /**
     * @var string[]
     */
    private $description;

    /**
     * @var bool
     */
    private $active;

    /**
     * @var int
     */
    private $position;



        /**
     * @return string[]
     */
    public function getName(): array
    {
        return $this->name;
    }

    /**
     * @return string[]
     */
    public function getDescription(): array
    {
        return $this->description;
    }

    /**
     * @return bool
     */
    public function getActive()
    {
        return $this->active;
    }

    /**
     * @return int
     */
    public function getPosition()
    {
        return $this->position;
    }



        /**
     * @param string[] $name
     */
    public function setName(array $name): CategoryCommandInterface
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @param string[] $description
     */
    public function setDescription(array $description): CategoryCommandInterface
    {
        $this->description = $description;
        return $this;
    }

    /**
     * @param bool $active
     */
    public function setActive($active): CategoryCommandInterface
    {
        $this->active = $active;
        return $this;
    }

    /**
     * @param int $position
     */
    public function setPosition($position): CategoryCommandInterface
    {
        $this->position = $position;
        return $this;
    }



}