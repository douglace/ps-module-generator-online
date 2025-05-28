<?php

namespace Yateo\Yatepress\Query;

use Yateo\Yatepress\Exception\InvalidPressIdException;
use Yateo\Yatepress\ValueObject\PressId;

class GetPressState
{
    /**
     * @var PressId
     */
    private $pressId;

    /**
     * @param int $pressId
     * @throws InvalidPressIdException
     */
    public function __construct($pressId)
    {
        $this->pressId = new PressId($pressId);
    }

    /**
     * @return PressId
     */
    public function getPressId(): PressId
    {
        return $this->pressId;
    }
}
