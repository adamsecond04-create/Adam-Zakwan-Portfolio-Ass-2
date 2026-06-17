<?php

include 'db_connection.php';

if (isset($_GET['temperature'])) {
    $temperature = $_GET['temperature'];
} else {
    $temperature = 0;
}

if (isset($_GET['humidity'])) {
    $humidity = $_GET['humidity'];
} else {
    $humidity = 0;
}

if (isset($_GET['gas'])) {
    $gas = $_GET['gas'];
} else {
    $gas = 0;
}

$sql = "
    INSERT INTO sensor_data
    (temperature, humidity, gas)
    VALUES
    ('$temperature', '$humidity', '$gas')
";

if (mysqli_query($conn, $sql)) {

    echo "Data inserted successfully";

} else {

    echo mysqli_error($conn);

}

?>