<?php

declare(strict_types=1);

namespace Acme\Catalog\Tests\Unit\Pricing;

use Acme\Catalog\Pricing\NonNegativeRuleProxy;
use Acme\Catalog\Pricing\RuleInterface;
use Acme\Catalog\Tests\Unit\AbstractCatalogTestCase;

final class NonNegativeRuleProxyTest extends AbstractCatalogTestCase
{
    public function testApplyDelegatesPositiveAmount(): void
    {
        $product = $this->createProduct(self::SKU_BOOK);
        $rule = $this->createMock(RuleInterface::class);
        $rule->expects($this->once())->method('apply')->with($product, self::PRICE_IN_CENTS)->willReturn(700);

        $this->assertSame(700, (new NonNegativeRuleProxy($rule))->apply($product, self::PRICE_IN_CENTS));
    }

    public function testApplyClampsNegativeAmountToZero(): void
    {
        $rule = $this->createMock(RuleInterface::class);
        $rule->expects($this->once())->method('apply')->willReturn(-300);

        $proxy = new NonNegativeRuleProxy($rule);

        $this->assertSame(0, $proxy->apply($this->createProduct(self::SKU_BOOK), self::PRICE_IN_CENTS));
    }

    public function testGetNameDelegatesToRule(): void
    {
        $rule = $this->createMock(RuleInterface::class);
        $rule->expects($this->once())->method('getName')->willReturn('wrapped');

        $proxy = new NonNegativeRuleProxy($rule);

        $this->assertSame('wrapped', $proxy->getName());
        $this->assertSame($rule, $proxy->rule());
    }
}
