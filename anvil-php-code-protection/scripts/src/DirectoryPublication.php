<?php

declare(strict_types=1);

namespace SkillTools;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;

final readonly class DirectoryPublication
{
    private string $destinationPath;
    private string $stagingPath;

    public function __construct(string $sourceRoot, string $destinationPath)
    {
        $destinationParent = realpath(dirname($destinationPath));
        if ($destinationParent === false || !is_dir($destinationParent)) {
            throw new RuntimeException('Destination parent must exist');
        }

        $destinationName = basename($destinationPath);
        if (in_array($destinationName, ['', '.', '..'], true)) {
            throw new RuntimeException('Destination must name a new directory');
        }

        $this->destinationPath = $destinationParent . '/' . $destinationName;
        if (str_starts_with($this->destinationPath . '/', $sourceRoot . '/')) {
            throw new RuntimeException('Destination must be outside source root');
        }

        $this->assertDestinationAbsent();
        $this->stagingPath = $destinationParent . '/.stub-staging-' . bin2hex(random_bytes(12));
        if (!mkdir($this->stagingPath, 0700)) {
            throw new RuntimeException('Cannot create staging directory');
        }
    }

    public function stageFile(string $relativePath, string $stubSource): string
    {
        if (str_contains($relativePath, '..') || str_starts_with($relativePath, '/')) {
            throw new RuntimeException('Invalid relative source path');
        }

        $stagedFile = $this->stagingPath . '/' . $relativePath;
        $parentPath = dirname($stagedFile);
        if (!is_dir($parentPath) && !mkdir($parentPath, 0700, true)) {
            throw new RuntimeException('Cannot create nested staging directory');
        }

        if (file_put_contents($stagedFile, $stubSource) !== strlen($stubSource)) {
            throw new RuntimeException('Cannot write complete stub');
        }

        return $stagedFile;
    }

    public function publishDirectory(): void
    {
        $publicationLock = $this->destinationPath . '.stub-publication-lock';
        if (!mkdir($publicationLock, 0700)) {
            throw new RuntimeException('Cannot acquire exclusive publication lock');
        }

        try {
            $this->assertDestinationAbsent();
            if (!rename($this->stagingPath, $this->destinationPath)) {
                throw new RuntimeException('Cannot publish staged directory');
            }
        } finally {
            rmdir($publicationLock);
        }
    }

    public function discardStagingDirectory(): void
    {
        if (!is_dir($this->stagingPath)) {
            return;
        }

        $directory = new RecursiveDirectoryIterator($this->stagingPath, RecursiveDirectoryIterator::SKIP_DOTS);
        $entries = new RecursiveIteratorIterator($directory, RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($entries as $entry) {
            if ($entry instanceof SplFileInfo) {
                $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
            }
        }

        rmdir($this->stagingPath);
    }

    private function assertDestinationAbsent(): void
    {
        if (file_exists($this->destinationPath) || is_link($this->destinationPath)) {
            throw new RuntimeException('Destination already exists');
        }
    }
}
