<?php
include 'db_connect.php';
include 'create_database.php';
include 'create_table.php';

// inserting data
$sql = "insert into stdData( Name, Email, Phone, Course, Date, Username, Password, Semester) values('Nimesh', 'nimesh@example.com', '1234567890', 'MERN Stack', '2023-01-01', 'nimesh', 'password', 'Fourth')";

if($conn->query($sql)){
    echo "Data insertion success: "."<br>";
}else{
    die("Data insertion failed: ".$conn->error);
}

?>