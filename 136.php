<?php
function singleNumber($nums){
    $res = 0;
    foreach($nums as $num) $res ^= $num;
    return $res;
}

$nums = json_decode(trim(fgets(STDIN)), true);
echo singleNumber($nums)."\n";