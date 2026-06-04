<?php
$a=10;
function f1(){
    global $a;
    $a++;
    echo "a=".$a;
}
function f2(){
    global $a;
    $a++;
    echo "a=".$a;
}
f1();
f2();
?>