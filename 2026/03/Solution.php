<?php

namespace Aoc\Year2026;

use Aoc\Input;
use Aoc\Puzzle;

class Day03 extends Puzzle {
    public function part1(Input $input): int {
        $lines = $input->getLines();
        $result = 0;

        for($i = 0; $i < count($lines); $i++) {
            for($j = 0; $j < strlen($lines[$i]); $j++) {
                if($lines[$i][$j] == '#') {
                    for($width = 1; $width < (count($lines) - $i); $width++) {
                        $square = $this->getSquare([$i, $j], $width);
                        $square_found = false;
                        foreach($square as $corner_no =>$coord) {
                            $x = $coord[0];
                            $y = $coord[1];
                            if(empty($lines[$x][$y]) || $lines[$x][$y] != '#'){
                                $square_found = false;
                                break;
                            }
                            $square_found = true;
                        }
                        if($square_found == true) {
                            $result++;
                        }
                    }
                }
            }
        }

        // $this->printTrees($lines);
        return $result;
    }
    public function getSquare(array $coord, int $width): array{
        $x = $coord[0];
        $y = $coord[1];

        return [
            $coord,
            [$x + $width, $y],
            [$x, $y + $width],
            [$x + $width, $y + $width],
        ];

    }

    public function part2(Input $input): int {
        // throw new \LogicException('Not implemented');
        return 0;
    }

    public function printTrees(array $coords): void {
        for($i = 0; $i < count($coords); $i++) {
            for($j = 0; $j < strlen($coords[$i]); $j++) {
                if($coords[$i][$j] == '#') {
                    echo "\e[0;32mx\e[0m";
                } else {
                    echo ".";
                }
            }
            echo PHP_EOL;
        }
    }

}   