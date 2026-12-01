<?php 
Namespace Aoc;

class Input {
    public string $rawfile;

    public function __construct(string $file) {
        $contents = file_get_contents($file);
        if ($contents === false) {
            throw new \RuntimeException("Unable to read input file: $file");
        }

        $this->rawfile = $contents;
    }

    public function getLines(string $delimiter = "\n"): array {
        $lines = explode($delimiter, str_replace("\r\n", "\n", $this->rawfile));
        if (end($lines) === '') {
            array_pop($lines);
        }

        return $lines;
    }

    public function get2dArraySplitByChar(string $char = ' '): array {
        $lines = [];
        foreach($this->getLines() as $line){
            if(trim($line) === '') continue;
            preg_match_all('/[^' . preg_quote($char, '/') . ']+/', $line, $matches);
            $lines[] = $matches[0];
        }
        return $lines;
    }

    public function transpose(array $input): array {
        return array_map(null, ...$input);
    }
}