<?php

declare(strict_types=1);

namespace Yateo\Yatepress\Hook;

final class DisplayHome extends AbstractHook
{

    public function run()
    {
        return "Hello world";
    }
}
