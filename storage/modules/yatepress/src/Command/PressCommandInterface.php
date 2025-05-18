<?php

namespace Yateo\Yatepress\Command;

interface PressCommandInterface
{
        /**
     * @return string
     */
    public function getTitle();

    /**
     * @return string
     */
    public function getDescription();

    /**
     * @return bool
     */
    public function getActive();

    /**
     * @return int
     */
    public function getRating();


}