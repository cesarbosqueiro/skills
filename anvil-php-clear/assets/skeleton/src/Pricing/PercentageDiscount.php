<?php

declare(strict_types=1);

namespace Acme\Catalog\Pricing;

use Acme\Catalog\Product\ProductInterface;

final class PercentageDiscount extends AbstractRule implements RuleInterface
{
    public const MAX_PERCENTAGE = 100;

    /**
     * @throws InvalidRuleException
     */
    public function __construct(
        private string $skuPrefix,
        private int $percentage,
    ) {
        if ($percentage < 0 || $percentage > self::MAX_PERCENTAGE) {
            throw new InvalidRuleException('rule.percentage.out_of_range');
        }
    }

    public function getName(): string
    {
        return 'percentage_discount.' . $this->skuPrefix;
    }

    protected function calculate(int $amountInCents): int
    {
        $discountInCents = intdiv($amountInCents * $this->percentage, self::MAX_PERCENTAGE);
        return $amountInCents - $discountInCents;
    }

    protected function isApplicable(ProductInterface $product): bool
    {
        return str_starts_with($product->getSku(), $this->skuPrefix);
    }
}
