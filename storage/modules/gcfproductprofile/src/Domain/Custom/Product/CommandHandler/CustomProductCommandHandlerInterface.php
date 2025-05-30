<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Domain\Custom\Product\CommandHandler;

use Dilios\Gcfproductprofile\Domain\Custom\Product\Command\CustomProductCommandInterface;
use Dilios\Gcfproductprofile\Exception\CannotSaveCustomProductFieldException;

interface CustomProductCommandHandlerInterface
{

    /**
     * @param CustomProductCommandInterface $command
     * @return int
     * @throws CannotSaveCustomProductFieldException
     */
    public function handle(CustomProductCommandInterface $command): int;



}