<?php

declare(strict_types=1);

namespace Acme\Catalog\Pricing;

use Acme\Catalog\Product\ProductInterface;

final class FixedSurcharge extends AbstractRule implements RuleInterface
{
    public function __construct(
        private int $surchargeInCents,
    ) {
    }

    public function getName(): string
    {
        return 'fixed_surcharge';
    }

    protected function calculate(int $amountInCents): int
    {
        return $amountInCents + $this->surchargeInCents;
    }

    protected function isApplicable(ProductInterface $product): bool
    {
        return $product->getPriceInCents() > 0;
    }
}
