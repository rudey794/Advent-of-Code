<?php
require __DIR__ . '/vendor/autoload.php';

use Aoc\Runner;

// Add commands here; each handler receives the arguments after its name.
$commands = [
    'run' => [
        'usage' => 'run <year> <day> [input]',
        'description' => 'Run a puzzle solution.',
        'handler' => function (array $args): void {
            if (count($args) < 2 || count($args) > 3 || !ctype_digit($args[0]) || !ctype_digit($args[1])) {
                throw new InvalidArgumentException('Usage: php exec.php run <year> <day> [input]');
            }

            (new Runner())->run((int) $args[0], (int) $args[1], $args[2] ?? 'test');
        },
    ],
    'create' => [
        'usage' => 'create <year> <day>',
        'description' => 'Create a new puzzle solution template.',
        'handler' => function (array $args): void {
            if (count($args) !== 2 || !ctype_digit($args[0]) || !ctype_digit($args[1])) {
                throw new InvalidArgumentException('Usage: php exec.php create <year> <day>');
            }
            new \Aoc\Creator((int) $args[0], (int) $args[1]);
        },
    ],
];

$args = array_slice($argv, 1);
$command = array_shift($args);

if ($command === null || in_array($command, ['help', '-h', '--help'], true)) {
    echo "Usage: php exec.php <command> [arguments]\n\nCommands:\n";
    foreach ($commands as $name => $definition) {
        echo "  {$definition['usage']}\n    {$definition['description']}\n";
    }
    exit($command === null ? 1 : 0);
}

if (ctype_digit($command)) {
    array_unshift($args, $command);
    $command = 'run';
}

if (!isset($commands[$command])) {
    fwrite(STDERR, "Unknown command: $command. Run 'php exec.php help' for usage.\n");
    exit(1);
}

try {
    $commands[$command]['handler']($args);
} catch (Throwable $exception) {
    fwrite(STDERR, "Error: {$exception->getMessage()}\n");
    exit(1);
}