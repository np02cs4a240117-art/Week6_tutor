<?php include 'db.php'; ?>
<?php
$conn = new mysqli("localhost", "root", "", "school_db");


if (isset($_POST['search'])) {
    $id = $_POST['id'];

    $sql = "SELECT * FROM students WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
    } else {
        echo "No record found!";
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $updateSql = "UPDATE students 
        SET name='$name', email='$email', course='$course' 
        WHERE id=$id";

    if ($conn->query($updateSql) === TRUE) {
        echo "Record updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Search Student by ID</h2>
<form method="post">
    ID: <input type="number" name="id" required>
    <input type="submit" name="search" value="Search">
</form>

<?php if (isset($row)) { ?>
<h2>Edit Student</h2>
<form method="post">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>
    Course: <input type="text" name="course" value="<?php echo $row['course']; ?>" required><br><br>

    <input type="submit" name="update" value="Update">
</form>
<?php } ?>
<button onclick="window.location.href='view.php'">View Students</button>
</body>
</html>
