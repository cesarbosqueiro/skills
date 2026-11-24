<?php

declare(strict_types=1);

namespace Acme\Catalog\Tests\Unit\Pricing;

use Acme\Catalog\Pricing\InvalidRuleException;
use Acme\Catalog\Pricing\PercentageDiscount;
use Acme\Catalog\Tests\Unit\AbstractCatalogTestCase;

final class PercentageDiscountTest extends AbstractCatalogTestCase
{
    public function testApplyDiscountsMatchingSku(): void
    {
        $rule = new PercentageDiscount('BOOK', 15);

        $this->assertSame(850, $rule->apply($this->createProduct(self::SKU_BOOK), self::PRICE_IN_CENTS));
    }

    public function testApplyKeepsAmountForOtherSku(): void
    {
        $rule = new PercentageDiscount('BOOK', 15);

        $this->assertSame(1000, $rule->apply($this->createProduct(self::SKU_FOOD), self::PRICE_IN_CENTS));
    }

    public function testGetNameIncludesPrefix(): void
    {
        $this->assertSame('percentage_discount.BOOK', (new PercentageDiscount('BOOK', 0))->getName());
    }

    public function testConstructAcceptsFullDiscount(): void
    {
        $rule = new PercentageDiscount('BOOK', PercentageDiscount::MAX_PERCENTAGE);

        $this->assertSame(0, $rule->apply($this->createProduct(self::SKU_BOOK), self::PRICE_IN_CENTS));
    }

    /**
     * @dataProvider outOfRangeProvider
     */
    public function testConstructRejectsOutOfRangePercentage(int $percentage): void
    {
        $this->expectException(InvalidRuleException::class);
        $this->expectExceptionMessage('rule.percentage.out_of_range');

        new PercentageDiscount('BOOK', $percentage);
    }

    /**
     * @return array<string, array{int}>
     */
    public function outOfRangeProvider(): array
    {
        return [
            'negative' => [-1],
            'above maximum' => [PercentageDiscount::MAX_PERCENTAGE + 1],
        ];
    }
}
