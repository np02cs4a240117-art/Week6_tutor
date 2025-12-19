<?php include 'db.php'; ?>

<h2>Add Student</h2>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Course: <input type="text" name="course"><br><br>
    <button type="submit">Add</button>
</form>

<?php
if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn,
        "INSERT INTO students (name,email,course)
         VALUES ('$name','$email','$course')"
    );

    header("Location: view.php");
}
?>

<button onclick="window.location.href='view.php'">View Students</button>