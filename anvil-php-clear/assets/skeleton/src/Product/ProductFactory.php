<?php

declare(strict_types=1);

namespace Acme\Catalog\Product;

final class ProductFactory implements ProductFactoryInterface
{
    /**
     * @param array<string, bool|float|int|string|null> $payload
     * @throws InvalidProductException
     */
    public function create(array $payload): ProductInterface
    {
        return new Product(
            $this->requireString($payload, 'sku'),
            $this->requireString($payload, 'name'),
            $this->requireInt($payload, 'price_in_cents')
        );
    }

    /**
     * @param array<string, bool|float|int|string|null> $payload
     * @throws InvalidProductException
     */
    private function requireString(array $payload, string $key): string
    {
        if (! isset($payload[$key]) || ! is_string($payload[$key])) {
            throw new InvalidProductException('product.' . $key . '.invalid');
        }
        return $payload[$key];
    }

    /**
     * @param array<string, bool|float|int|string|null> $payload
     * @throws InvalidProductException
     */
    private function requireInt(array $payload, string $key): int
    {
        if (! isset($payload[$key]) || ! is_int($payload[$key])) {
            throw new InvalidProductException('product.' . $key . '.invalid');
        }
        return $payload[$key];
    }
}
