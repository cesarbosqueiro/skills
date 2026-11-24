<?php

declare(strict_types=1);

namespace Acme\Catalog\Tests\Unit\Product;

use Acme\Catalog\Product\ProductBuilder;
use Acme\Catalog\Product\ProductFactory;
use Acme\Catalog\Product\ProductFactoryInterface;
use Acme\Catalog\Tests\Unit\AbstractCatalogTestCase;

final class ProductBuilderTest extends AbstractCatalogTestCase
{
    public function testBuildDelegatesToFactory(): void
    {
        $expectedProduct = $this->createProduct(self::SKU_BOOK);
        $productFactory = $this->createMock(ProductFactoryInterface::class);
        $productFactory->expects($this->once())
            ->method('create')
            ->with(['sku' => self::SKU_BOOK, 'name' => 'Book', 'price_in_cents' => self::PRICE_IN_CENTS])
            ->willReturn($expectedProduct);

        $product = (new ProductBuilder($productFactory))
            ->sku(self::SKU_BOOK)
            ->name('Book')
            ->priceInCents(self::PRICE_IN_CENTS)
            ->build();

        $this->assertSame($expectedProduct, $product);
    }

    public function testBuildMatchesFactoryResult(): void
    {
        $productFactory = new ProductFactory();

        $product = (new ProductBuilder($productFactory))->sku(self::SKU_FOOD)->name('Food')->build();

        $this->assertSame($productFactory, (new ProductBuilder($productFactory))->productFactory());
        $this->assertSame(self::SKU_FOOD, $product->getSku());
        $this->assertSame(0, $product->getPriceInCents());
    }
}
