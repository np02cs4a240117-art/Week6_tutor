<?php include 'db.php'; ?>
<?php


$result = mysqli_query($conn, "SELECT * FROM students");
?>

<h2>Student List</h2>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['course'] . "</td>";
    echo "</tr>";
}
?>

</table> <br> </br>
<button onclick="window.location.href='add.php'">Add_Students</button> <br>
</br>
<button onclick="window.location.href='edit.php'">Edit_Students</button> <br></br>
<button onclick="window.location.href='delete.php'">Deleted_Students</button>
