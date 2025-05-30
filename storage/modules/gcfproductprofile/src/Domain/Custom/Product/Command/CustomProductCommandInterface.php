<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Domain\Custom\Product\Command;

use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;

interface CustomProductCommandInterface
{
    public function getId(): int;

    public function setId(int $id): CustomProductCommandInterface;

    public function getProductId(): ProductId;

    public function setProductId(ProductId $productId): CustomProductCommandInterface;

    /**
     * @return int
     */
    public function getFruite(): int;

    /**
     * @param int $fruite
     */
    public function setFruite(int $fruite): CustomProductCommandInterface;

    /**
     * @return int
     */
    public function getFrais(): int;

    /**
     * @param int $frais
     */
    public function setFrais(int $frais): CustomProductCommandInterface;

    /**
     * @return int
     */
    public function getLeger(): int;

    /**
     * @param int $leger
     */
    public function setLeger(int $leger): CustomProductCommandInterface;

    /**
     * @return int
     */
    public function getSec(): int;

    /**
     * @param int $sec
     */
    public function setSec(int $sec): CustomProductCommandInterface;

    /**
     * @return string[]
     */
    public function getTitle(): array;

    /**
     * @param string[] $title
     */
    public function setTitle(array $title): CustomProductCommandInterface;

    /**
     * @return string[]
     */
    public function getDescription(): array;

    /**
     * @param string[] $description
     */
    public function setDescription(array $description): CustomProductCommandInterface;

}