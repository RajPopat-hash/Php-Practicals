<?php include 'db.php'; ?>
<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">Edit Student</h2>
    <form method="POST" enctype="multipart/form-data" class="p-4 bg-white shadow rounded">
        <div class="mb-3"><input type="text" name="name" class="form-control" value="<?= $row['name'] ?>" required></div>
        <div class="mb-3"><input type="text" name="mobile" class="form-control" value="<?= $row['mobile'] ?>" required></div>
        <div class="mb-3"><textarea name="address" class="form-control" required><?= $row['address'] ?></textarea></div>
        <div class="mb-3"><input type="text" name="education" class="form-control" value="<?= $row['education'] ?>" required></div>
        <div class="mb-3"><input type="text" name="school_college" class="form-control" value="<?= $row['school_college'] ?>" required></div>
        <div class="mb-3"><input type="file" name="photo" class="form-control"></div>
        <button type="submit" name="update" class="btn btn-primary">💾 Update</button>
        <a href="index.php" class="btn btn-secondary ms-2">Back</a>
    </form>
</div>
</body>
</html>