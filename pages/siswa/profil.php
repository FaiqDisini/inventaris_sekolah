<?php
require_once 'config/database.php';

// Get user data
 $stmt = $conn->prepare("SELECT u.*, k.nama as nama_kelas FROM users u LEFT JOIN kelas k ON u.kelas_id = k.id WHERE u.id = ?");
 $stmt->execute([$user_id]);
 $user = $stmt->fetch(PDO::FETCH_ASSOC);

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    
    $stmt = $conn->prepare("UPDATE users SET nama = ? WHERE id = ?");
    $stmt->execute([$nama, $user_id]);
    
    // Update password jika diisi
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$password, $user_id]);
    }
    
    echo '<div class="alert alert-success">Profil berhasil diperbarui!</div>';
    
    // Refresh data
    $stmt = $conn->prepare("SELECT u.*, k.nama as nama_kelas FROM users u LEFT JOIN kelas k ON u.kelas_id = k.id WHERE u.id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h2>Profil Siswa</h2>

<form method="POST" action="">
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" value="<?php echo $user['username']; ?>" readonly>
    </div>
    
    <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" value="<?php echo $user['nama']; ?>" required>
    </div>
    
    <div class="form-group">
        <label>Kelas</label>
        <input type="text" value="<?php echo $user['nama_kelas']; ?>" readonly>
    </div>
    
    <div class="form-group">
        <label for="password">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
        <input type="password" id="password" name="password">
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
</form>