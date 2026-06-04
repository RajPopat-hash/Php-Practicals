

<?php

$student=array("modiji","amitji","yogiji","yadavji");

echo $student[0];

echo "<br>".$student[2]."<br>";

echo"<br><br>fetch array element using foreach<br>";

foreach($student as $value) //it is execute for all array element.It is execute till last array element is found.
{
echo $value."<br>";
}
echo"<br><br>";

echo "fetch array element using for loop<br>";
 $name = count($student);
 for($i=0;$i<$name;$i++)
{
echo $student[$i]."<br>";
}
?>

