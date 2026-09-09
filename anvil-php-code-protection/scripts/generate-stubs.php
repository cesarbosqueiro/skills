<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use SkillTools\StubGeneration;

try {
    if ($argc !== 3) {
        throw new RuntimeException('Usage: php generate-stubs.php SOURCE NEW_DESTINATION');
    }

    (new StubGeneration())->generateDirectory($argv[1], $argv[2]);
} catch (Throwable $failure) {
    fwrite(STDERR, $failure->getMessage() . PHP_EOL);
    exit(1);
}
