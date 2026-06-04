<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">Add Student</h2>
    <form method="POST" enctype="multipart/form-data" class="p-4 bg-white shadow rounded">
        <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
        <div class="mb-3"><input type="text" name="mobile" class="form-control" placeholder="Mobile No" required></div>
        <div class="mb-3"><textarea name="address" class="form-control" placeholder="Address" required></textarea></div>
        <div class="mb-3"><input type="text" name="education" class="form-control" placeholder="Current Education" required></div>
        <div class="mb-3"><input type="text" name="school_college" class="form-control" placeholder="School/College Name" required></div>
        <div class="mb-3"><input type="file" name="photo" class="form-control" required></div>
        <button type="submit" name="submit" class="btn btn-success">✅ Add Student</button>
        <a href="index.php" class="btn btn-secondary ms-2">Back</a>
    </form>
</div>
</body>
</html>