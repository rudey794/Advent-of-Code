<?php

namespace Aoc;

class Creator {

    public function __construct(int $year, int $day) {
        if ($year < 2015) {
            throw new \InvalidArgumentException('Year must be 2015 or later.');
        }
        if ($day < 1 || $day > 25) {
            throw new \InvalidArgumentException('Day must be between 1 and 25.');
        }

        $day = str_pad($day, 2, '0', STR_PAD_LEFT);
        $template = file_get_contents(__DIR__ . '/Solution.tpl');
        if ($template === false) {
            throw new \RuntimeException('Could not read the solution template.');
        }
        $solution = str_replace(['{{year}}', '{{day}}'], [(string) $year, $day], $template);

        $dir = dirname(__DIR__) . "/$year/$day";
        if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
            throw new \RuntimeException("Could not create directory: $dir");
        }

        foreach (['Solution.php' => $solution, 'input.txt' => '', 'test.txt' => ''] as $name => $contents) {
            $path = "$dir/$name";
            if (is_file($path)) {
                echo "Already exists: $path\n";
                continue;
            }

            $file = fopen($path, 'x');
            if ($file === false) {
                throw new \RuntimeException("Could not create file: $path");
            }
            try {
                if (fwrite($file, $contents) !== strlen($contents)) {
                    throw new \RuntimeException("Could not write file: $path");
                }
            } finally {
                fclose($file);
            }
            echo "Created: $path\n";
        }
    }
}