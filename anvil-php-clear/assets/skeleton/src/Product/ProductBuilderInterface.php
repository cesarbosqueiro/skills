<?php

declare(strict_types=1);

namespace Acme\Catalog\Product;

interface ProductBuilderInterface
{
    /**
     * @throws InvalidProductException
     */
    public function build(): ProductInterface;

    public function name(string $name): ProductBuilderInterface;

    public function priceInCents(int $priceInCents): ProductBuilderInterface;

    public function sku(string $sku): ProductBuilderInterface;
}
