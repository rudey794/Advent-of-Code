<?php 

namespace Aoc\Year2026;

use Aoc\Input;
use Aoc\Puzzle;

class Day01 extends Puzzle {

    public function part1(Input $input): int {
        $frequency_array = array_count_values($input->getLines());
        $result = 1;
        for($i = 0; $i < 3; $i++) {
            $max = max($frequency_array);
            $key = array_search($max, $frequency_array);
            $result *= $key;
            unset($frequency_array[$key]);
        }

        return $result;
    }

    public function part2(Input $input): int {
        $frequency_array = array_count_values($input->getLines());
        $result = 1;
        for($i = 0; $i < 3; $i++) {
            $min = min($frequency_array);
            $key = array_search($min, $frequency_array);
            $result *= $key;
            unset($frequency_array[$key]);
        }
        return $result;
    }
}

