<?php

include 'db_connect.php';
$database = "dbCollage";
// creating db
$sql = "create database if not exists $database";
if($conn->query($sql)){
    echo "Database creation sucess: ". "<br>";
}else{
    die("Database creation failed: ".$conn->error);
}

// selecting db
if($conn->select_db($database)){
    echo "Database '$database' selected successfully: "."<br>";
}else{
    die("DB selection failed: ".$conn->error);
}


// here ..............

?>

