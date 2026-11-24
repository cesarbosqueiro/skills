<?php

declare(strict_types=1);

namespace Acme\Catalog\Pricing;

use Iterator;

final class RuleRegistry implements RuleRegistryInterface
{
    /** @var array<string, RuleInterface> */
    private array $rules = [];

    /**
     * @throws DuplicateRuleException
     */
    public function add(RuleInterface $rule): RuleRegistryInterface
    {
        $ruleName = $rule->getName();
        if (isset($this->rules[$ruleName])) {
            throw new DuplicateRuleException('rule.duplicate');
        }
        $this->rules[$ruleName] = $rule;
        return $this;
    }

    /**
     * @return Iterator<int, RuleInterface>
     */
    public function getRules(): Iterator
    {
        foreach ($this->rules as $rule) {
            yield $rule;
        }
    }
}
