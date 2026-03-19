<?php

declare(strict_types=1);

namespace {{ AuthorName }}\Module\{{ ModuleName }}\Domain\Custom\Product\Command;

use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;

final class CustomProductCommand implements CustomProductCommandInterface
{
    /**
     * @var int
     */
    private $id;

    /**
     * @var ProductId
     */
    private $productId;

    {{ properties }}

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function setId(int $id): CustomProductCommandInterface
    {
        $this->id = $id;
        return $this;
    }

    public function getProductId(): ProductId
    {
        return $this->productId;
    }

    public function setProductId(ProductId $productId): CustomProductCommandInterface
    {
        $this->productId = $productId;
        return $this;
    }

    {{ methods }}
}