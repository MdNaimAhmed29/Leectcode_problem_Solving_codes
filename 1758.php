<?php

class Solution {
    function minOperations($s) {
        $n = strlen($s);
        $flipsIfStartWith0 = 0;
        $flipsIfStartWith1 = 0;

        for ($i = 0; $i < $n; $i++) {
            $expected0 = ($i % 2 == 0) ? '0' : '1';
            $expected1 = ($i % 2 == 0) ? '1' : '0';

            if ($s[$i] != $expected0) $flipsIfStartWith0++;
            if ($s[$i] != $expected1) $flipsIfStartWith1++;
        }

        return min($flipsIfStartWith0, $flipsIfStartWith1);
    }
}

// Terminal input and output
$solution = new Solution();
$input = trim(fgets(STDIN));
echo $solution->minOperations($input) . "\n";
