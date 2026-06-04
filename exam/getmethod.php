<html>  
<?php
$name = "";
$password = "";
//
?>

<form method="get">
    <label>Name:
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
    </label><br><br>

    <label>Password:
        <input type="password" name="password" value="<?= htmlspecialchars($password) ?>">
    </label><br><br>

    <input type="submit" value="Submit">
</form>
</html>