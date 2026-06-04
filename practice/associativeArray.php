<?php
$student=array("name"=>"Balaji Computer","city"=>"Rajkot","course"=>"BCA","college"=>"Poojara Plot","mobile no"=>"1231234569");

echo"print using foreach loop <br>";
foreach($student as $detail)
{
	echo $detail."<br>";
}

$keys=array_keys($student);
print_r($keys);

echo"print using for loop<br>";
$result=count($student);

for($i=0;$i<$result;$i++)
{
	echo $student[$keys[$i]]."<br>";
}
?>