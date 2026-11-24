<?php

declare(strict_types=1);

namespace Acme\Catalog\Pricing;

use Acme\Catalog\Product\ProductInterface;

interface PriceCalculatorInterface
{
    public function calculate(ProductInterface $product): int;
}
