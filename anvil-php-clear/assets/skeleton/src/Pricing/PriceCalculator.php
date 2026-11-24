<?php

declare(strict_types=1);

namespace Acme\Catalog\Pricing;

use Acme\Catalog\Product\ProductInterface;

final class PriceCalculator implements PriceCalculatorInterface
{
    public function __construct(
        private RuleRegistryInterface $ruleRegistry,
    ) {
    }

    public function calculate(ProductInterface $product): int
    {
        $amountInCents = $product->getPriceInCents();
        foreach ($this->ruleRegistry()->getRules() as $rule) {
            $amountInCents = $rule->apply($product, $amountInCents);
        }
        return $amountInCents;
    }

    public function ruleRegistry(): RuleRegistryInterface
    {
        return $this->ruleRegistry;
    }
}
