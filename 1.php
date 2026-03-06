<?php

class Solution{

    function twoSum($nums, $target)
    {
        $map = [];

        foreach ($nums as $i => $num)
        {
            if(isset($map[$target-$num]))
            {
                return [$map[$target-$num], $i];
            }

            else
            {
                $map[$num] = $i;
            }

        }
        return [];
    }

}

$nums = array_map('intval', array_map('trim', explode(' ', trim(fgets(STDIN)))));
$target = intval(trim(fgets(STDIN)));

$result = (new Solution)->twoSum($nums,$target);
echo "[".implode(",", $result)."]\n";