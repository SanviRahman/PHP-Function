<?php

function add($a,$b){
    echo $a+$b.PHP_EOL;
}
function sub($a,$b){
    echo $a-$b.PHP_EOL;
}
function mul($a,$b){
    echo $a*$b.PHP_EOL;
}
function div($a,$b){
    echo $a/$b.PHP_EOL;
}


function calculation($callback1,$callback2,$callback3,$callback4){
    $callback1(4,2);
    $callback2(4,2);
    $callback3(4,2);
    $callback4(4,2);
}

calculation("add","sub","mul","div");
