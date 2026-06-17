<?php
include 'db_connection.php';

// Ambil 1 baris data yang paling terakhir dimasukkan
$sql = "SELECT * FROM sensor_data ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $sql);

// Set nilai default sekiranya database masih kosong
$temperature = "0.00";
$humidity = "0.00";
$gas = "0.00";

if ($row = mysqli_fetch_assoc($result)) {
    // Kita ambil kolum yang betul-betul wujud dalam database kau sahaja
    $temperature = $row['temperature'];
    $humidity    = $row['humidity'];
    $gas         = $row['gas'];
    
    // ❌ Baris lama yang ada $row['light'] telah dibuang untuk elakkan ralat
}
?>

