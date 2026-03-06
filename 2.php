<?php
class ListNode {
    public $val = 0;
    public $next = null;
    function __construct($val=0,$next=null){$this->val=$val;$this->next=$next;}
}

class Solution {
    function addTwoNumbers($l1,$l2){
        $dummy = new ListNode();
        $cur = $dummy;
        $c = 0;
        while($l1||$l2||$c){
            $sum = ($l1?$l1->val:0)+($l2?$l2->val:0)+$c;
            $cur->next = new ListNode($sum%10);
            $c = intdiv($sum,10);
            $cur = $cur->next;
            $l1 = $l1?$l1->next:null;
            $l2 = $l2?$l2->next:null;
        }
        return $dummy->next;
    }
}

function createList($line){
    $nums = array_map('intval', explode(' ', trim($line)));
    $dummy = new ListNode();
    $cur = $dummy;
    foreach($nums as $n){
        $cur->next = new ListNode($n);
        $cur = $cur->next;
    }
    return $dummy->next;
}

function printList($head){
    $res = [];
    while($head){
        $res[] = $head->val;
        $head = $head->next;
    }
    echo "[".implode(",", $res)."]\n";
}

$l1 = createList(fgets(STDIN));
$l2 = createList(fgets(STDIN));

$result = (new Solution)->addTwoNumbers($l1,$l2);
printList($result);