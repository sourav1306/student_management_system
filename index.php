<?php
include "db.php";

if (isset($_POST["add"])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    if (!empty($name) && !empty($email) && !empty($course)) {
        $sql = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";
        mysqli_query($conn, $sql);
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('All fields are required');</script>";
    }
}

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h2>Add Student</h2>
<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" required><br>

    <label>Email:</label>
    <input type="email" name="email" required><br>

    <label>Course:</label>
    <input type="text" name="course" required><br>

    <button type="submit" name="add">Add Student</button>
</form>

<hr>

<h2>Student Records</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Action</th>
    </tr>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['course'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</div>
</body>
</html>
