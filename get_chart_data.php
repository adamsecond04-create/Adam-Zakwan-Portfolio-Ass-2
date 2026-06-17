<?php
header('Content-Type: application/json');
include 'db_connection.php';

// Ambil 10 data paling terkini
$sql = "SELECT * FROM sensor_data ORDER BY id DESC LIMIT 10";
$result = mysqli_query($conn, $sql);

$response = array();

if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        // Sumbat setiap baris database ke dalam array sebagai satu pakej data lengkap
        $response[] = array(
            'temperature' => (float)$row['temperature'], 
            'humidity'    => (float)$row['humidity'],
            'gas'         => (float)$row['gas'],
            'created_at'  => $row['created_at']
        );
    }
}

// Terbalikkan array supaya data paling lama di kiri, data paling baru di hujung kanan sekali.
// Ini penting supaya 'data[data.length - 1]' dalam JS index.php sentiasa dapat bacaan terkini!
$response = array_reverse($response);

// Keluarkan hasil dalam bentuk JSON bersih
echo json_encode($response);
?>