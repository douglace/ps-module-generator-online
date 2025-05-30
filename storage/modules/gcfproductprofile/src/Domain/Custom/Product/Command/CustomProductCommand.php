<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Domain\Custom\Product\Command;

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

    /**
     * @var int
     */
    private $fruite;

    /**
     * @var int
     */
    private $frais;

    /**
     * @var int
     */
    private $leger;

    /**
     * @var int
     */
    private $sec;

    /**
     * @var string[]
     */
    private $title;

    /**
     * @var string[]
     */
    private $description;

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

    /**
     * @return int
     */
    public function getFruite(): int
    {
        return $this->fruite;
    }

    /**
     * @param int $fruite
     */
    public function setFruite(int $fruite): CustomProductCommandInterface
    {
        $this->fruite = $fruite;
        return $this;
    }

    /**
     * @return int
     */
    public function getFrais(): int
    {
        return $this->frais;
    }

    /**
     * @param int $frais
     */
    public function setFrais(int $frais): CustomProductCommandInterface
    {
        $this->frais = $frais;
        return $this;
    }

    /**
     * @return int
     */
    public function getLeger(): int
    {
        return $this->leger;
    }

    /**
     * @param int $leger
     */
    public function setLeger(int $leger): CustomProductCommandInterface
    {
        $this->leger = $leger;
        return $this;
    }

    /**
     * @return int
     */
    public function getSec(): int
    {
        return $this->sec;
    }

    /**
     * @param int $sec
     */
    public function setSec(int $sec): CustomProductCommandInterface
    {
        $this->sec = $sec;
        return $this;
    }

    /**
     * @return string[]
     */
    public function getTitle(): array
    {
        return $this->title ?? [];
    }

    /**
     * @param string[] $title
     */
    public function setTitle(array $title): CustomProductCommandInterface
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @return string[]
     */
    public function getDescription(): array
    {
        return $this->description ?? [];
    }

    /**
     * @param string[] $description
     */
    public function setDescription(array $description): CustomProductCommandInterface
    {
        $this->description = $description;
        return $this;
    }
}