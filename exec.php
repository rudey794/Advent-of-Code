<?php
require __DIR__ . '/vendor/autoload.php';

use Aoc\Runner;

if ($argc < 3 || !ctype_digit($argv[1]) || !ctype_digit($argv[2])) {
    echo "Usage: php exec.php <year> <day> [input]\n";
    exit(1);
}

$type = $argv[3] ?? 'test';

try {
    (new Runner())->run((int) $argv[1], (int) $argv[2], $type);
} catch (Throwable $exception) {
    fwrite(STDERR, "Error: {$exception->getMessage()}\n");
    exit(1);
}