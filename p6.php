<?php
$a=12;
$b= 10;
function add() {
    global $a;
    $a++;
    echo "value of a is".$a;
}
add();

echo"<br>a=".$a."b=".$b;
?>