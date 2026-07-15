<?php
$servername = "localhost";
$username = "root";
$password = "nimesh123@??";
$database = "dbCollage";

// creating connection
$conn = new mysqli($servername, $username, $password);
if($conn->connect_errno != 0){
    die("Connection failed: ".$conn->connect_error);
}else{
    echo "Connection success: "."<br>";
}


?>
