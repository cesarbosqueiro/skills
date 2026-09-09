<?php

declare(strict_types=1);

namespace SkillTools;

use PhpParser\Comment;
use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\PropertyHook;
use PhpParser\Node\Stmt;
use PhpParser\NodeVisitorAbstract;
use RuntimeException;

final class StubBodyVisitor extends NodeVisitorAbstract
{
    public function enterNode(Node $node): ?Node
    {
        $documentation = array_filter(
            $node->getComments(),
            static fn (Comment $documentation): bool => $documentation instanceof Doc,
        );
        $node->setAttribute('comments', array_values($documentation));

        if ($node instanceof Stmt\ClassMethod || $node instanceof Stmt\Function_) {
            if ($node->stmts !== null) {
                $node->stmts = [];
            }
        }

        if ($node instanceof PropertyHook && $node->body !== null) {
            $node->body = [];
        }

        if ($node instanceof Expr && !$this->isDeclarativeExpression($node)) {
            throw new RuntimeException('Unsupported executable expression in declaration: ' . $node->getType());
        }

        return null;
    }

    private function isDeclarativeExpression(Expr $expression): bool
    {
        $declarativeTypes = [
            Expr\Variable::class,
            Node\Scalar::class,
            Expr\ConstFetch::class,
            Expr\ClassConstFetch::class,
            Expr\Array_::class,
            Expr\UnaryMinus::class,
            Expr\UnaryPlus::class,
            Expr\BooleanNot::class,
            Expr\BitwiseNot::class,
            Expr\BinaryOp::class,
            Expr\Ternary::class,
        ];
        foreach ($declarativeTypes as $declarativeType) {
            if ($expression instanceof $declarativeType) {
                return true;
            }
        }

        return false;
    }
}
