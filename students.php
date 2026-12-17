<?php
require 'connect.php';
$stmt = $pdo->query('SELECT * FROM Students ORDER BY studentId');
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>

    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr>
        <?php foreach ($students as $row): ?>
            <tr>
                <td><?= (int)$row['studentId'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['courses']) ?></td>

            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>