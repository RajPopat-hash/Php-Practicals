<?php
$multiArray = array(
    array("raj", "popat", 20),
    array("samir", "junjunwala", 25),
    array("jethalal", "gada", 22)
);
foreach ($multiArray as $printArray) {
    echo "naME IS: $printArray[0] <br> surname is:  $printArray[1] <br> Age is: $printArray[2] <br><br>";
}