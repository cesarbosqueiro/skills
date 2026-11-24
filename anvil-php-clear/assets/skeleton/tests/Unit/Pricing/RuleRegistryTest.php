<?php

declare(strict_types=1);

namespace Acme\Catalog\Tests\Unit\Pricing;

use Acme\Catalog\Pricing\DuplicateRuleException;
use Acme\Catalog\Pricing\FixedSurcharge;
use Acme\Catalog\Pricing\PercentageDiscount;
use Acme\Catalog\Pricing\RuleRegistry;
use Acme\Catalog\Tests\Unit\AbstractCatalogTestCase;

final class RuleRegistryTest extends AbstractCatalogTestCase
{
    public function testGetRulesKeepsRegistrationOrder(): void
    {
        $discount = new PercentageDiscount('BOOK', 10);
        $surcharge = new FixedSurcharge(100);

        $ruleRegistry = (new RuleRegistry())->add($discount)->add($surcharge);

        $this->assertSame([$discount, $surcharge], iterator_to_array($ruleRegistry->getRules(), false));
    }

    public function testAddRejectsDuplicateName(): void
    {
        $ruleRegistry = (new RuleRegistry())->add(new FixedSurcharge(100));

        $this->expectException(DuplicateRuleException::class);
        $this->expectExceptionMessage('rule.duplicate');

        $ruleRegistry->add(new FixedSurcharge(200));
    }
}
