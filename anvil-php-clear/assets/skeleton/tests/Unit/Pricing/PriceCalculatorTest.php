<?php

declare(strict_types=1);

namespace Acme\Catalog\Tests\Unit\Pricing;

use Acme\Catalog\Pricing\FixedSurcharge;
use Acme\Catalog\Pricing\NonNegativeRuleProxy;
use Acme\Catalog\Pricing\PercentageDiscount;
use Acme\Catalog\Pricing\PriceCalculator;
use Acme\Catalog\Pricing\RuleRegistry;
use Acme\Catalog\Pricing\RuleRegistryInterface;
use Acme\Catalog\Tests\Unit\AbstractCatalogTestCase;
use ArrayIterator;

final class PriceCalculatorTest extends AbstractCatalogTestCase
{
    public function testCalculateAppliesRulesInOrder(): void
    {
        $ruleRegistry = (new RuleRegistry())
            ->add(new PercentageDiscount('BOOK', 50))
            ->add(new NonNegativeRuleProxy(new FixedSurcharge(-600)));

        $calculator = new PriceCalculator($ruleRegistry);

        $this->assertSame(0, $calculator->calculate($this->createProduct(self::SKU_BOOK)));
        $this->assertSame($ruleRegistry, $calculator->ruleRegistry());
    }

    public function testCalculateWithoutRulesReturnsBasePrice(): void
    {
        $ruleRegistry = $this->createMock(RuleRegistryInterface::class);
        $ruleRegistry->expects($this->once())->method('getRules')->willReturn(new ArrayIterator([]));

        $calculator = new PriceCalculator($ruleRegistry);

        $this->assertSame(self::PRICE_IN_CENTS, $calculator->calculate($this->createProduct(self::SKU_FOOD)));
    }
}
