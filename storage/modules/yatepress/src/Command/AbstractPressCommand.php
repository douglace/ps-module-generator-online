<?php

declare(strict_types=1);

namespace Yateo\Yatepress\Command;

abstract class AbstractPressCommand implements PressCommandInterface
{
   
        /**
     * @var string[]
     */
    private $title;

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
    private $rating;

    /**
     * @var int
     */
    private $position;



        /**
     * @return string[]
     */
    public function getTitle(): array
    {
        return $this->title;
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
    public function getRating()
    {
        return $this->rating;
    }

    /**
     * @return int
     */
    public function getPosition()
    {
        return $this->position;
    }



        /**
     * @param string[] $title
     */
    public function setTitle(array $title): PressCommandInterface
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @param string[] $description
     */
    public function setDescription(array $description): PressCommandInterface
    {
        $this->description = $description;
        return $this;
    }

    /**
     * @param bool $active
     */
    public function setActive($active): PressCommandInterface
    {
        $this->active = $active;
        return $this;
    }

    /**
     * @param int $rating
     */
    public function setRating($rating): PressCommandInterface
    {
        $this->rating = $rating;
        return $this;
    }

    /**
     * @param int $position
     */
    public function setPosition($position): PressCommandInterface
    {
        $this->position = $position;
        return $this;
    }



}