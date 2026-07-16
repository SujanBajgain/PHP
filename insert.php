<?php
include 'db_connect.php';
include 'create_database.php';
include 'create_table.php';

// inserting data
$sql = "insert into stdData( Name, Email, Phone, Course, Date, Username, Password, Semester) values('Sujan', 'bajgainsujan555@gmail.com', '1234567890', 'python', '2023-01-01', '', 'password', 'Fourth')";

if($conn->query($sql)){
    echo "Data insertion success: "."<br>";
}else{
    die("Data insertion failed: ".$conn->error);
}

?>
