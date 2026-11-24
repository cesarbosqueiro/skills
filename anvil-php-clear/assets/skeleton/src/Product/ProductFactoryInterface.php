<?php

declare(strict_types=1);

namespace Acme\Catalog\Product;

interface ProductFactoryInterface
{
    /**
     * @param array<string, bool|float|int|string|null> $payload
     * @throws InvalidProductException
     */
    public function create(array $payload): ProductInterface;
}
