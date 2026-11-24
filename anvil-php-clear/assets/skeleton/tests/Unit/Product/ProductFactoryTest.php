<?php

declare(strict_types=1);

namespace Acme\Catalog\Tests\Unit\Product;

use Acme\Catalog\Product\InvalidProductException;
use Acme\Catalog\Product\ProductFactory;
use Acme\Catalog\Tests\Unit\AbstractCatalogTestCase;

final class ProductFactoryTest extends AbstractCatalogTestCase
{
    public function testCreateBuildsProductFromPayload(): void
    {
        $product = (new ProductFactory())->create([
            'sku' => self::SKU_BOOK,
            'name' => 'Book',
            'price_in_cents' => self::PRICE_IN_CENTS,
        ]);

        $this->assertSame(self::SKU_BOOK, $product->getSku());
        $this->assertSame('Book', $product->getName());
        $this->assertSame(self::PRICE_IN_CENTS, $product->getPriceInCents());
    }

    /**
     * @dataProvider invalidPayloadProvider
     * @param array<string, bool|float|int|string|null> $payload
     */
    public function testCreateRejectsInvalidPayload(array $payload, string $expectedMessage): void
    {
        $this->expectException(InvalidProductException::class);
        $this->expectExceptionMessage($expectedMessage);

        (new ProductFactory())->create($payload);
    }

    /**
     * @return array<string, array{array<string, bool|float|int|string|null>, string}>
     */
    public function invalidPayloadProvider(): array
    {
        return [
            'missing sku' => [['name' => 'Book', 'price_in_cents' => 1], 'product.sku.invalid'],
            'null name' => [['sku' => self::SKU_BOOK, 'name' => null, 'price_in_cents' => 1], 'product.name.invalid'],
            'string price' => [
                ['sku' => self::SKU_BOOK, 'name' => 'Book', 'price_in_cents' => '1'],
                'product.price_in_cents.invalid',
            ],
            'missing price' => [['sku' => self::SKU_BOOK, 'name' => 'Book'], 'product.price_in_cents.invalid'],
        ];
    }
}
