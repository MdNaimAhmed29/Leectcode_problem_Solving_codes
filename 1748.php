<?php

class Solution
{
/**
* Function to check if a binary string has at most one contiguous segment of 1s
*
* @param String $s  Binary string (only '0' and '1', first character is always '1')
* @return Boolean   Returns true if all 1s form a single contiguous segment, otherwise false
*/
    function checkOnesSegment($s)
    {

// strpos($s, "01") searches for the pattern "01" in the string
// "01" means a 1-segment ended and a new segment might start later
// If "01" is found, it means there are multiple 1-segments
// If "01" is NOT found, all 1s are in a single contiguous segment
        return strpos($s, "01") === false;
    }
}