<?php

declare(strict_types=1);

namespace SkillTools;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;

final readonly class SourceFiles
{
    private string $sourcePath;

    public function __construct(string $sourcePath)
    {
        if (is_link($sourcePath)) {
            throw new RuntimeException('Source symlinks are not supported');
        }

        $resolvedPath = realpath($sourcePath);
        if ($resolvedPath === false || (!is_file($resolvedPath) && !is_dir($resolvedPath))) {
            throw new RuntimeException('Source does not exist');
        }

        $this->sourcePath = $resolvedPath;
    }

    public function rootPath(): string
    {
        return is_dir($this->sourcePath) ? $this->sourcePath : dirname($this->sourcePath);
    }

    /** @return array<string, string> */
    public function phpFiles(): array
    {
        if (is_file($this->sourcePath)) {
            return $this->singlePhpFile();
        }

        $filesByRelativePath = [];
        $directory = new RecursiveDirectoryIterator($this->sourcePath, RecursiveDirectoryIterator::SKIP_DOTS);
        $entries = new RecursiveIteratorIterator($directory, RecursiveIteratorIterator::SELF_FIRST);

        foreach ($entries as $entry) {
            if (!$entry instanceof SplFileInfo || $entry->isLink()) {
                throw new RuntimeException('Invalid source entry or symlink');
            }

            if ($entry->isFile() && $entry->getExtension() === 'php') {
                $relativePath = substr($entry->getPathname(), strlen($this->sourcePath) + 1);
                $filesByRelativePath[$relativePath] = $entry->getPathname();
            }
        }

        if ($filesByRelativePath === []) {
            throw new RuntimeException('Source contains no PHP files');
        }

        ksort($filesByRelativePath);

        return $filesByRelativePath;
    }

    /** @return array<string, string> */
    private function singlePhpFile(): array
    {
        if (pathinfo($this->sourcePath, PATHINFO_EXTENSION) !== 'php') {
            throw new RuntimeException('Source file must have php extension');
        }

        return [basename($this->sourcePath) => $this->sourcePath];
    }
}
