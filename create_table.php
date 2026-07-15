<?php
include 'db_connect.php';
include 'create_database.php';

// creating table
$sql = " Create table if not exists stdData(
         ID int(10) unsigned auto_increment primary key,
         Name varchar(30) not null,
         Email varchar(25) not null,
         Phone varchar(15) not null,
         Course varchar(40) not null,
         Date DATE not null,
         Username varchar(20) not null,
         Password varchar(10) not null,
         Semester varchar(20) not null
)";

if($conn->query($sql)){
    echo "Table creation success: "."<br>";
}else{
    echo "Table creation failed: ".$conn->error;
}

?>