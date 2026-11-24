<?php

declare(strict_types=1);

namespace Acme\Catalog\Tests\Unit;

use Acme\Catalog\Product\Product;
use Acme\Catalog\Product\ProductInterface;
use PHPUnit\Framework\TestCase;

abstract class AbstractCatalogTestCase extends TestCase
{
    public const SKU_BOOK = 'BOOK-001';
    public const SKU_FOOD = 'FOOD-001';
    public const PRICE_IN_CENTS = 1000;

    protected function createProduct(string $sku, int $priceInCents = self::PRICE_IN_CENTS): ProductInterface
    {
        return new Product($sku, 'Product ' . $sku, $priceInCents);
    }
}
