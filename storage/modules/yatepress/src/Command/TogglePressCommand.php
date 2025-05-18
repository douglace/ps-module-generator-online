<?php

namespace Yateo\Yatepress\Command;

use Yateo\Yatepress\Command\EspritPressIdentifierCommandInterface;
use Yateo\Yatepress\Exception\CannotToggleEspritPressException;
use Yateo\Yatepress\Exception\InvalidEspritPressIdException;
use Yateo\Yatepress\ValueObject\EspritPressId;

final class TogglePressCommand implements PressIdentifierCommandInterface
{
    use PressIdentifierCommandTrait;

    /**
     * @var boolean
     */
    private $active;

    /**
     * @param PressId|int $pressId
     * @throws InvalidPressIdException
     * @throws CannotTogglePressException
     */
    public function __construct($pressId, $active)
    {
        if(is_int($pressId)) {
            $pressId = new PressId($pressId);
        } elseif (!($pressId instanceof PressId)) {
            throw new CannotTogglePressException("The press Id is invalid");
        }
        $this->pressId = $pressId;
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