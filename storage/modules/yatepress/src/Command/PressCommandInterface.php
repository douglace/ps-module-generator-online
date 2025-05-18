<?php

namespace Yateo\Yatepress\Command;

interface PressCommandInterface
{
        /**
     * @return string[]
     */
    public function getTitle(): array;

    /**
     * @param string[] $title
     * @return PressCommandInterface
     */
    public function setTitle(array $title): PressCommandInterface;

    /**
     * @return string[]
     */
    public function getDescription(): array;

    /**
     * @param string[] $description
     * @return PressCommandInterface
     */
    public function setDescription(array $description): PressCommandInterface;

    /**
     * @return bool
     */
    public function getActive();

    /**
     * @param bool $active
     * @return PressCommandInterface
     */
    public function setActive($active): PressCommandInterface;

    /**
     * @return int
     */
    public function getRating();

    /**
     * @param int $rating
     * @return PressCommandInterface
     */
    public function setRating($rating): PressCommandInterface;

    /**
     * @return int
     */
    public function getPosition();

    /**
     * @param int $position
     * @return PressCommandInterface
     */
    public function setPosition($position): PressCommandInterface;


}