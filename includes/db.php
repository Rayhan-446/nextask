<?php

$conn = mysqli_connect(
    "localhost",
    "nextask_user",
    "nextask123",
    "nextask"
);

if(!$conn){
    die("Database Connection Failed");
}

?>
