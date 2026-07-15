<?php

include 'db_connect.php';
include 'create_database.php';

$sql = "delete from stdData where ID=2";
if($conn->query($sql)){
    echo "Data deletion success: "."<br>";
}else{
    die("Data deletion failed: ".$conn->error)
}


?>