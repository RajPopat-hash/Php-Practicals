<?php
$a="";
if(isset($a))
{
    echo "variable is set";
}
else
{
    echo "variable is not set";
}
$array = array("name"=>"abc","age"=>22);
echo "<br>";
echo isset($array['age'])?'array is set':'array is not set';
?>