<?php

$a = 100 ;

$b = 40 ;

// AND operation

if ($a=100&& $b==0)

echo "True";

else

echo "False";

//OR operation

if ($a =100|| $b== 0 )
echo "True";

else

echo "<br>False";

//NOT operation

if($a != 200) {
	echo "<br>True";
} else {
	echo "<br>False";
}

if (!($a=200))

echo "<br>True";

else

echo "<br>False";

?>