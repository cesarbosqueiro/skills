<?php

declare(strict_types=1);

namespace Acme\Catalog\Pricing;

use Acme\Catalog\Product\ProductInterface;

interface RuleInterface
{
    public function apply(ProductInterface $product, int $amountInCents): int;

    public function getName(): string;
}
