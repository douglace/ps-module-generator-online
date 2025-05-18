<?php

namespace Yateo\Yatepress\Command;

use Yateo\Yatepress\ValueObject\PressId;

interface PressIdentifierCommandInterface
{
    public function getPressId(): PressId;
}