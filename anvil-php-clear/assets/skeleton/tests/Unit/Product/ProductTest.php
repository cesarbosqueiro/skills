<?php

declare(strict_types=1);

namespace Acme\Catalog\Tests\Unit\Product;

use Acme\Catalog\Product\InvalidProductException;
use Acme\Catalog\Product\Product;
use Acme\Catalog\Tests\Unit\AbstractCatalogTestCase;

final class ProductTest extends AbstractCatalogTestCase
{
    public function testConstructExposesValues(): void
    {
        $product = new Product(self::SKU_BOOK, 'Book', self::PRICE_IN_CENTS);

        $this->assertSame(self::SKU_BOOK, $product->getSku());
        $this->assertSame('Book', $product->getName());
        $this->assertSame(self::PRICE_IN_CENTS, $product->getPriceInCents());
    }

    public function testConstructRejectsBlankSku(): void
    {
        $this->expectException(InvalidProductException::class);
        $this->expectExceptionMessage('product.sku.empty');

        new Product('  ', 'Book', self::PRICE_IN_CENTS);
    }

    public function testConstructRejectsNegativePrice(): void
    {
        $this->expectException(InvalidProductException::class);
        $this->expectExceptionMessage('product.price.negative');

        new Product(self::SKU_BOOK, 'Book', -1);
    }

    public function testConstructAcceptsZeroPrice(): void
    {
        $product = new Product(self::SKU_BOOK, 'Book', 0);

        $this->assertSame(0, $product->getPriceInCents());
    }
}
