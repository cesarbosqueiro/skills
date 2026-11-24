<?php

declare(strict_types=1);

namespace Acme\Catalog\Tests\Unit\Pricing;

use Acme\Catalog\Pricing\FixedSurcharge;
use Acme\Catalog\Tests\Unit\AbstractCatalogTestCase;

final class FixedSurchargeTest extends AbstractCatalogTestCase
{
    public function testApplyAddsSurchargeToPricedProduct(): void
    {
        $rule = new FixedSurcharge(250);

        $this->assertSame(1250, $rule->apply($this->createProduct(self::SKU_BOOK), self::PRICE_IN_CENTS));
        $this->assertSame('fixed_surcharge', $rule->getName());
    }

    public function testApplySkipsFreeProduct(): void
    {
        $rule = new FixedSurcharge(250);

        $this->assertSame(0, $rule->apply($this->createProduct(self::SKU_BOOK, 0), 0));
    }
}
