<?php
include 'db_connection.php';

if (isset($_POST['submit'])) {
    // 1. Ambil data input borang dan bersihkan untuk elakkan SQL Injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $image_name = null; // Default jika user tidak muat naik gambar

    // 2. Semak proses muat naik gambar
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $file_name = $_FILES['image']['name'];
        $file_tmp  = $_FILES['image']['tmp_name'];
        
        // Dapatkan format ekstensi fail (.jpg, .png dll)
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png');

        // Jika ekstensi dibenarkan
        if (in_array($file_ext, $allowed_ext)) {
            // Cipta nama gambar unik berasaskan timestamp agar fail tidak bertindih
            $image_name = "feedback_" . time() . "." . $file_ext;
            $upload_path = "uploads/" . $image_name;

            // Pindahkan fail dari memori sementara ke folder uploads
            move_uploaded_file($file_tmp, $upload_path);
        } else {
            // Jika format fail tidak betul, sekat penghantaran
            header("Location: submit_feedback.php?status=error");
            exit();
        }
    }

    // 3. Masukkan data ke dalam pangkalan data menggunakan struktur SQL jadual feedback
    $sql = "INSERT INTO feedback (name, email, category, message, image) VALUES ('$name', '$email', '$category', '$message', '$image_name')";
    
    if (mysqli_query($conn, $sql)) {
        // Berjaya: Redirect semula ke halaman borang dengan status sukses
        header("Location: submit_feedback.php?status=success");
    } else {
        // Gagal: Hantar status error
        header("Location: submit_feedback.php?status=error");
    }
} else {
    // Jika cuba akses fail ini secara terus tanpa isi borang, tendang balik
    header("Location: submit_feedback.php");
}
?>