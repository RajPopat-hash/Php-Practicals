<!--static variable-->
<?php
function counter(){
    $a=7;
    static $count= 0;
    echo "static value".$count."<br>";
    
    echo"<br>Normal Value  ". $a."<br>";
    $count++;
    $a++;


}
counter();
counter();
?>