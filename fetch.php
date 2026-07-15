<?php

include 'db_connect.php';
include 'create_database.php';

// selecting data
$sql = "select * from stdData";

//execute sql and get result object in case of select query
$result = $conn->query($sql);

//check if result object contain any record
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Courses</th>
    <th>DOB</th>
    <th>Username</th>
    <th>Password</th>
    <th>Semester</th>
    </tr>";

//fetch single row from result object as an associative array
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row["ID"] . "</td>";
    echo "<td>" . $row["Name"] . "</td>";
    echo "<td>" . $row["Email"] . "</td>";
    echo "<td>" . $row["Phone"] . "</td>";
    echo "<td>" . $row["Course"] . "</td>";
    echo "<td>" . $row["Date"] . "</td>";
    echo "<td>" . $row["Username"] . "</td>";
    echo "<td>" . $row["Password"] . "</td>";
    echo "<td>" . $row["Semester"] . "</td>";
    echo "</tr>";
}
}else{
    echo "Not record found: ";
}

?>