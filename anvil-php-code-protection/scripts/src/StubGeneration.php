<?php

declare(strict_types=1);

namespace SkillTools;

final readonly class StubGeneration
{
    public function generateDirectory(string $sourcePath, string $destinationPath): void
    {
        $sourceFiles = new SourceFiles($sourcePath);
        $publication = new DirectoryPublication($sourceFiles->rootPath(), $destinationPath);
        $renderer = new StubRenderer();
        $syntaxCheck = new PhpSyntaxCheck();

        try {
            foreach ($sourceFiles->phpFiles() as $relativePath => $sourceFile) {
                $stubSource = $renderer->renderSource($sourceFile);
                $stagedFile = $publication->stageFile($relativePath, $stubSource);
                $syntaxCheck->validateFile($stagedFile);
            }

            $publication->publishDirectory();
        } finally {
            $publication->discardStagingDirectory();
        }
    }
}
