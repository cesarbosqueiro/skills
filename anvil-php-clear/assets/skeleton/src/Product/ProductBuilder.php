<?php

declare(strict_types=1);

namespace Acme\Catalog\Product;

final class ProductBuilder implements ProductBuilderInterface
{
    private string $sku = '';
    private string $name = '';
    private int $priceInCents = 0;

    public function __construct(
        private ProductFactoryInterface $productFactory,
    ) {
    }

    /**
     * @throws InvalidProductException
     */
    public function build(): ProductInterface
    {
        return $this->productFactory()->create([
            'sku' => $this->sku,
            'name' => $this->name,
            'price_in_cents' => $this->priceInCents,
        ]);
    }

    public function name(string $name): ProductBuilderInterface
    {
        $this->name = $name;
        return $this;
    }

    public function priceInCents(int $priceInCents): ProductBuilderInterface
    {
        $this->priceInCents = $priceInCents;
        return $this;
    }

    public function productFactory(): ProductFactoryInterface
    {
        return $this->productFactory;
    }

    public function sku(string $sku): ProductBuilderInterface
    {
        $this->sku = $sku;
        return $this;
    }
}
