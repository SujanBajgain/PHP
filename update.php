<?php

include 'db_connect.php';
include 'create_database.php';



$sql = "update stdData set Name='Nimesh Hero' where ID=1";
if($conn->query($sql)){
    echo "Date update success: "."<br>";
}else{
    die("Data update failed: ".$conn->error);
}

?>