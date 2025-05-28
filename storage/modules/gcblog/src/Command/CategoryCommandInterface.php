<?php

namespace Dilios\Gcblog\Command;

interface CategoryCommandInterface
{
        /**
     * @return string[]
     */
    public function getName(): array;

    /**
     * @param string[] $name
     * @return CategoryCommandInterface
     */
    public function setName(array $name): CategoryCommandInterface;

    /**
     * @return string[]
     */
    public function getDescription(): array;

    /**
     * @param string[] $description
     * @return CategoryCommandInterface
     */
    public function setDescription(array $description): CategoryCommandInterface;

    /**
     * @return bool
     */
    public function getActive();

    /**
     * @param bool $active
     * @return CategoryCommandInterface
     */
    public function setActive($active): CategoryCommandInterface;

    /**
     * @return int
     */
    public function getPosition();

    /**
     * @param int $position
     * @return CategoryCommandInterface
     */
    public function setPosition($position): CategoryCommandInterface;


}