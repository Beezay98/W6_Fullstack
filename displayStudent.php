<?php
require_once "db.php"; // includes database conncetion file

$result = $conn->query("SELECT * FROM students");
?>

<h2>All Students</h2>
<body>
    <link rel="stylesheet" href="style.css">
</body>
<table border ="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

<?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['ID'] ?></td>
        <td><?= $row['Name'] ?></td>
        <td><?= $row['Email'] ?></td>
        <td><?= $row['Course'] ?></td>
        <td>
            <a href="editStudent.php?id=<?= $row['ID'] ?>">Edit</a> | 
            <a href="deleteStudent.php?id=<?= $row['ID'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
<?php endwhile; ?>
</table>

<br>
<a href="index.php">Back to Home</a>
