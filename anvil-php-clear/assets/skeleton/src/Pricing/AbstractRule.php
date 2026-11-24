<?php

declare(strict_types=1);

namespace Acme\Catalog\Pricing;

use Acme\Catalog\Product\ProductInterface;

abstract class AbstractRule implements RuleInterface
{
    final public function apply(ProductInterface $product, int $amountInCents): int
    {
        if (! $this->isApplicable($product)) {
            return $amountInCents;
        }
        return $this->calculate($amountInCents);
    }

    abstract protected function calculate(int $amountInCents): int;

    abstract protected function isApplicable(ProductInterface $product): bool;
}
