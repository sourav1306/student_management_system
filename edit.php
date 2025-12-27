<?php
include "db.php";
$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id=$id";
$result = mysqli_query($conn, $sql);
$student = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h2>Edit Student</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $student['id'] ?>">

    <label>Name:</label>
    <input type="text" name="name" value="<?= $student['name'] ?>" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $student['email'] ?>" required><br>

    <label>Course:</label>
    <input type="text" name="course" value="<?= $student['course'] ?>" required><br>

    <button type="submit" name="update">Update</button>
</form>

</div>
</body>
</html>
