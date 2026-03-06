<?php
function stringScore($s){
    $score = 0;
    for($i = 1; $i < strlen($s); $i++){
        $score += abs(ord($s[$i]) - ord($s[$i-1]));
    }
    return $score;
}

// Read input from terminal
$s = trim(fgets(STDIN));

// Calculate and print the score
echo stringScore($s) . "\n";