<?php

declare(strict_types=1);

namespace Acme\Catalog\Pricing;

use Iterator;

interface RuleRegistryInterface
{
    /**
     * @throws DuplicateRuleException
     */
    public function add(RuleInterface $rule): RuleRegistryInterface;

    /**
     * @return Iterator<int, RuleInterface>
     */
    public function getRules(): Iterator;
}
