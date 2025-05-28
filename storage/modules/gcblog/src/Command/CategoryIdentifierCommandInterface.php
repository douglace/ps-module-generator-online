<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\ValueObject\CategoryId;

interface CategoryIdentifierCommandInterface
{
    public function getCategoryId(): CategoryId;
}