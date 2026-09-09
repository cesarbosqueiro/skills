<?php

declare(strict_types=1);

namespace SkillTools;

use PhpParser\Node;
use PhpParser\Node\Stmt;
use RuntimeException;

final readonly class DeclarationFilter
{
    /** @param array<Stmt> $declarations
     *  @return array<Stmt>
     */
    public function filterDeclarations(array $declarations): array
    {
        foreach ($declarations as $declaration) {
            if ($declaration instanceof Stmt\Namespace_) {
                $declaration->stmts = $this->filterDeclarations($declaration->stmts);
                continue;
            }

            if ($declaration instanceof Stmt\Declare_) {
                $this->validateDeclare($declaration);
                continue;
            }

            if (!$this->isApiDeclaration($declaration)) {
                throw new RuntimeException('Executable or conditional top-level code is not supported');
            }
        }

        return $declarations;
    }

    private function isApiDeclaration(Node $declaration): bool
    {
        return $declaration instanceof Stmt\ClassLike
            || $declaration instanceof Stmt\Function_
            || $declaration instanceof Stmt\Use_
            || $declaration instanceof Stmt\GroupUse
            || $declaration instanceof Stmt\Const_
            || $declaration instanceof Stmt\Nop;
    }

    private function validateDeclare(Stmt\Declare_ $declaration): void
    {
        if ($declaration->stmts !== null) {
            throw new RuntimeException('Executable declare blocks are not supported');
        }

        foreach ($declaration->declares as $directive) {
            if ($directive->key->toString() !== 'strict_types') {
                throw new RuntimeException('Only strict_types declaration is supported');
            }
        }
    }
}
