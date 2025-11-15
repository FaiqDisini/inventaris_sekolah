<?php
require_once '../../config/database.php'; // Adjust the path to the database configuration file

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    
    // Cek apakah user ada
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        // Hapus user
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        
        // Redirect kembali ke halaman manajemen user
        header("Location: ../../index.php?page=manajemen_user");
        exit();
    } else {
        echo "User tidak ditemukan!";
    }
} else {
    echo "ID user tidak valid!";
}
?>