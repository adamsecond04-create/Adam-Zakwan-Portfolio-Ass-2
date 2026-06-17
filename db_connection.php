<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "kitchen_system";

$conn = mysqli_connect(
    $servername,
    $username,
    $password,
    $database
);

if (!$conn) {

    die(
        "Database Connection Failed: "
        . mysqli_connect_error()
    );

}

// Uncomment for testing database connection
 //echo "Database Connected Successfully";

?>