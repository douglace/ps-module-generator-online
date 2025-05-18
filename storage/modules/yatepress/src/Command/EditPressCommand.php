<?php

declare(strict_types=1);

namespace Yateo\Yatepress\Command;

final class EditPressCommand extends AbstractPressCommand implements PressIdentifierCommandInterface
{
    use PressIdentifierCommandTrait;
}
