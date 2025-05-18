<?php

namespace Yateo\Yatepress\Command;

use Yateo\Yatepress\Exception\InvalidPressIdException;
use Yateo\Yatepress\ValueObject\PressId;

trait PressIdentifierCommandTrait
{
    /**
     * @var PressId
     */
    private $pressId;

    /**
     * @param PressId $pressId
     * @throws InvalidPressIdException
     */
    public function __construct($pressId)
    {
        if(is_int($pressId)) {
            $pressId = new PressId($pressId);
        } elseif (!($pressId instanceof PressId)) {
            throw new InvalidPressIdException("The press Id is invalid");
        }
        $this->espritPressId = $espritPressId;
    }

    public function getPressId(): PressId
    {
        return $this->pressId;
    }
}