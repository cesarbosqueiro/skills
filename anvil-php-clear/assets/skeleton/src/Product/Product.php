<?php

declare(strict_types=1);

namespace Acme\Catalog\Product;

final class Product implements ProductInterface
{
    /**
     * @throws InvalidProductException
     */
    public function __construct(
        private string $sku,
        private string $name,
        private int $priceInCents,
    ) {
        if (trim($sku) === '') {
            throw new InvalidProductException('product.sku.empty');
        }
        if ($priceInCents < 0) {
            throw new InvalidProductException('product.price.negative');
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPriceInCents(): int
    {
        return $this->priceInCents;
    }

    public function getSku(): string
    {
        return $this->sku;
    }
}
