<?php
$name ="";
$password ="";
$city ="";
$gender ="";
$address ="";
$hobbies =[];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = ($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';
    $city = $_POST['city'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = ($_POST['address'] ?? '');
    $hobbies = $_POST['hobby'] ?? [];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registration form</title>
</head>
<body>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">  
  Name: <input type="text" name="name" value="">
  <br><br>
    Password: <input type="password" name="password" value="">
  <br><br>
    City:
  <select name="city">
    <option value="">Select</option>
    <option value="rajkot" <?php if ($city == 'rajkot') ;?>>Rajkot</option>
    <option value="amreli" <?php if ($city == 'amreli') ;?>>Amreli</option>
    <option value="surat" <?php if ($city == 'surat') ;?>>Surat</option>
    </select>
    <br><br>
    Address: <textarea name="address"></textarea>
    <br><br>
    Gender:
  <input type="radio" name="gender" <?php if (isset($gender) && $gender=="male") echo "checked";?> value="male">Male
  <input type="radio" name="gender" <?php if (isset($gender) && $gender=="female") echo "checked";?> value="female">Female
  <input type="radio" name="gender" <?php if (isset($gender) && $gender=="other") echo "checked";?> value="other">Other 
    <br><br>
    Hobbies:
  <input type="checkbox" name="hobby[]" <?php if(in_array("cricket",$hobbies)) echo "checked";?> value="cricket">Cricket
  <input type="checkbox" name="hobby[]" <?php if(in_array("reading",$hobbies)) echo "checked";?> value="reading">Reading
  <input type="checkbox" name="hobby[]" <?php if(in_array("sleeping",$hobbies)) echo "checked";?> value="traveling">Traveling
    <br><br>    
    <input type="submit" name="ok" value="Submit">
</form>
</body>
</html>
