<?php

declare(strict_types=1);

namespace SkillTools;

use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\ParserFactory;
use PhpParser\PrettyPrinter\Standard;
use RuntimeException;

final readonly class StubRenderer
{
    public function renderSource(string $sourcePath): string
    {
        $sourceCode = file_get_contents($sourcePath);
        if ($sourceCode === false) {
            throw new RuntimeException('Cannot read source file');
        }

        $parser = (new ParserFactory())->createForHostVersion();
        $declarations = $parser->parse($sourceCode);
        if ($declarations === null || $declarations === []) {
            throw new RuntimeException('Source has no declarations');
        }

        $declarationFilter = new DeclarationFilter();
        $filteredDeclarations = $declarationFilter->filterDeclarations($declarations);
        $traverser = new NodeTraverser(new NameResolver(), new StubBodyVisitor());
        $stubDeclarations = $traverser->traverse($filteredDeclarations);
        $stubSource = (new Standard())->prettyPrintFile($stubDeclarations) . "\n";

        foreach (explode("\n", $stubSource) as $sourceLine) {
            if (mb_strlen(str_replace("\t", '    ', $sourceLine)) > 120) {
                throw new RuntimeException('Stub exceeds 120 columns; safe signature formatting is required');
            }
        }

        return $stubSource;
    }
}
