<?php

namespace Aoc\Year2026;

use Aoc\Input;
use Aoc\Puzzle;

class Day02 extends Puzzle {
    public function part1(Input $input): int {
        $program = "roygbv";
        $line = $input->rawfile;
        $current_pos = 0;
        $result = 0;
        foreach(str_split($line) as $char) {
            $index = strpos($program, $char);
            $distance = $this->getDistance($current_pos, $index);
            $current_pos = $index;
            $result += $distance;
        }

        return $result;
    }
    public function getDistance(int $current_pos, int $index): int {
        $distance = ($index + 6 - $current_pos) % 6;
        if($distance == 0) {
            $distance = 6;
        }
        return $distance;
    }

    public function part2(Input $input): int {
        $program = "roygbv";
        $result = 0;
        $char_array = str_split($input->rawfile);
        $counted_chars = array_count_values($char_array);
        $current_pos = 0;
        $max_distance = 0;
        while(array_sum($counted_chars) > 0) { 
            $max_distance = 0;
            $best_char = '';
            foreach(str_split($program) as $char) {
                if(empty($counted_chars[$char])) {
                    continue;
                }
                $index = strpos($program, $char);
                $distance = $this->getDistance($current_pos, $index);
                if($distance > $max_distance) {
                    $max_distance = $distance;
                    $best_char = $char;
                }
            }
            $index = strpos($program, $best_char);
            $distance = $this->getDistance($current_pos, $index);
            $current_pos = $index;
            $result += $distance;
            $counted_chars[$best_char]--;
        }


        return $result;
    }
}   