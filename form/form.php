<?php

function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES); }

$cities = ['' => '-- Select --', 'New York'=>'New York', 'London'=>'London', 'Tokyo'=>'Tokyo', 'Sydney'=>'Sydney'];
$hobbyOptions = ['reading','sports','music','travel'];

$name = $city = $gender = $address = "";
$hobbies = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';
    $city = $_POST['city'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $hobbies = $_POST['hobby'] ?? [];
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sample Form</title>
</head>
<body>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <h2>Submitted data</h2>
    <ul>
        <li>Name: <?= e($name) ?></li>
        <li>Password: (hidden, <?= strlen($password ?? '') ?> chars)</li>
        <li>City: <?= e($city) ?: 'None' ?></li>
        <li>Gender: <?= e($gender) ?: 'None' ?></li>
        <li>Address: <?= nl2br(e($address)) ?: 'None' ?></li>
        <li>Hobbies: <?= !empty($hobbies) ? e(implode(', ', $hobbies)) : 'None' ?></li>
    </ul>
    <hr>
<?php endif; ?>

<form method="post" action="<?= e($_SERVER['PHP_SELF']) ?>">
    <label>Name: <input type="text" name="name" value="<?= e($name) ?>"></label><br><br>

    <label>Password: <input type="password" name="password" value=""></label><br><br>

    <label>City:
        <select name="city">
            <?php foreach ($cities as $val => $label): ?>
                <option value="<?= e($val) ?>" <?= $city === $val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <br><br>

    Gender:
    <?php foreach (['male','female','other'] as $g): ?>
        <label><input type="radio" name="gender" value="<?= e($g) ?>" <?= $gender === $g ? 'checked' : '' ?>> <?= ucfirst($g) ?></label>
    <?php endforeach; ?>
    <br><br>

    <label>Address:<br>
        <textarea name="address" rows="4" cols="40"><?= e($address) ?></textarea>
    </label>
    <br><br>

    Hobbies:<br>
    <?php foreach ($hobbyOptions as $h): ?>
        <label><input type="checkbox" name="hobby[]" value="<?= e($h) ?>" <?= in_array($h, $hobbies) ? 'checked' : '' ?>> <?= ucfirst($h) ?></label><br>
    <?php endforeach; ?>
    <br>

    <button type="submit">Submit</button>
</form>

</body>
</html>
