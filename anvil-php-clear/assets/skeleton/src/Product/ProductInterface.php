<?php

declare(strict_types=1);

namespace Acme\Catalog\Product;

interface ProductInterface
{
    public function getName(): string;

    public function getPriceInCents(): int;

    public function getSku(): string;
}
