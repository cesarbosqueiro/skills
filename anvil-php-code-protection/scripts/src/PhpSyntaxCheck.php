<?php

declare(strict_types=1);

namespace SkillTools;

use RuntimeException;

final readonly class PhpSyntaxCheck
{
    public function validateFile(string $sourcePath): void
    {
        $descriptors = [1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
        $process = proc_open([PHP_BINARY, '-n', '-l', $sourcePath], $descriptors, $pipes);
        if (!is_resource($process)) {
            throw new RuntimeException('Cannot launch PHP syntax check');
        }

        $standardOutput = stream_get_contents($pipes[1]);
        $standardError = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitStatus = proc_close($process);

        if ($exitStatus !== 0) {
            throw new RuntimeException('Stub syntax rejected: ' . $standardOutput . $standardError);
        }
    }
}
