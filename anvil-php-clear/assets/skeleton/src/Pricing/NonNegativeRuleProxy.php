<?php

declare(strict_types=1);

namespace Acme\Catalog\Pricing;

use Acme\Catalog\Product\ProductInterface;

final class NonNegativeRuleProxy implements RuleInterface
{
    public function __construct(
        private RuleInterface $rule,
    ) {
    }

    public function apply(ProductInterface $product, int $amountInCents): int
    {
        return max(0, $this->rule()->apply($product, $amountInCents));
    }

    public function getName(): string
    {
        return $this->rule()->getName();
    }

    public function rule(): RuleInterface
    {
        return $this->rule;
    }
}
