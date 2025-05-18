<?php

namespace Yateo\Yatepress\Command;

use Yateo\Yatepress\Command\PressIdentifierCommandInterface;
use Yateo\Yatepress\ValueObject\PressId;

final class DeletePressCommand implements PressIdentifierCommandInterface
{
    use PressIdentifierCommandTrait;
}