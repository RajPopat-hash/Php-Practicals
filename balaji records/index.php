<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">Balaji Computer Class - Student Records</h2>
    <a href="add.php" class="btn btn-primary mb-3">➕ Add New Student</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Photo</th><th>Name</th><th>Mobile</th><th>Address</th><th>Education</th><th>School/College</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM students");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td><img src='uploads/{$row['photo']}' width='80' class='rounded'></td>
                <td>{$row['name']}</td>
                <td>{$row['mobile']}</td>
                <td>{$row['address']}</td>
                <td>{$row['education']}</td>
                <td>{$row['school_college']}</td>
                <td>
                    <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                    <a href='delete.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this student?\")'>Delete</a>
                </td>
            </tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>