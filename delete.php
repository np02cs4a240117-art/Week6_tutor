<?php include 'db.php'; ?>
<?php
$conn = new mysqli("localhost", "root", "", "school_db");

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $conn->query("DELETE FROM students WHERE id=$id");
    echo "Student deleted!";
}
?>


<form method="post">
    Enter Student ID to Delete: <input type="number" name="id" required>
    <input type="submit" name="delete" value="Delete">
</form>
<button onclick="window.location.href='view.php'">View Students</button>
