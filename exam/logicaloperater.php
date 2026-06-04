<html>
<?php
$a = 30;
$b = 50;
$c = 20;
echo (" $a "."<br>"." $b "."<br>"." $c "."<br>");
if ($a > $b && $a < $c)
{
    echo "A is greater";
}
elseif($b > $a && $b < $c)
{
    echo "B is greater";
}   
else{
    echo "C is greater<br>";
}
$d = 10;
$e = 10;
$f = 10;
echo (" $d "."<br>"." $e "."<br>"." $f "."<br>");
if ($d==$e || $e==$f || $d==$f)
{
    echo "Values are equal";
}
?>
</html>