<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../../config/database.php';

// Cek apakah user memiliki akses admin dan ambil data user
 $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
 $stmt->execute([$_SESSION['user_id']]);
 $user_data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user_data || $user_data['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Get user ID dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php?page=manajemen_user");
    exit();
}

 $user_id = $_GET['id'];

// Get data user yang akan diedit
 $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
 $stmt->execute([$user_id]);
 $user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: index.php?page=manajemen_user");
    exit();
}

// Proses update user
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $kelas_id = $_POST['kelas_id'] ?? null;
    $lab_id = $_POST['lab_id'] ?? null;
    
    try {
        // Update data user
        $stmt = $conn->prepare("UPDATE users SET nama = ?, username = ?, role = ?, kelas_id = ?, lab_id = ? WHERE id = ?");
        $stmt->execute([$nama, $username, $role, $kelas_id, $lab_id, $user_id]);
        
        // Update password jika diisi
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$password, $user_id]);
        }
        
        // Update kelas jika role wali kelas
        if ($role == 'wali_kelas' && $kelas_id) {
            $stmt = $conn->prepare("UPDATE kelas SET wali_kelas_id = ? WHERE id = ?");
            $stmt->execute([$user_id, $kelas_id]);
        } else {
            // Reset wali_kelas_id jika role berubah
            $stmt = $conn->prepare("UPDATE kelas SET wali_kelas_id = NULL WHERE wali_kelas_id = ?");
            $stmt->execute([$user_id]);
        }
        
        // Update laboratorium jika role penjaga lab
        if ($role == 'laboran' && $lab_id) {
            $stmt = $conn->prepare("UPDATE laboratorium SET penjaga_lab_id = ? WHERE id = ?");
            $stmt->execute([$user_id, $lab_id]);
        } else {
            // Reset penjaga_lab_id jika role berubah
            $stmt = $conn->prepare("UPDATE laboratorium SET penjaga_lab_id = NULL WHERE penjaga_lab_id = ?");
            $stmt->execute([$user_id]);
        }
        
        $_SESSION['edit_success'] = "User berhasil diperbarui!";
        header("Location: ../../index.php?page=manajemen_user");
        exit();
    } catch(PDOException $e) {
        $error = "Username sudah digunakan!";
    }
}

// Get data kelas
 $kelas = $conn->query("SELECT * FROM kelas ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);

// Get data lab
 $lab = $conn->query("SELECT * FROM laboratorium ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Sistem Inventaris Sekolah</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS tambahan untuk memperbaiki tumpang tindih */
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            z-index: 2;
            color: #7f8c8d;
        }
        
        .input-group input,
        .input-group select {
            width: 100%;
            padding: 12px 15px 12px 45px; /* Tambah padding kiri untuk ruang icon */
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #fff;
            z-index: 1;
        }
        
        .input-group input:focus,
        .input-group select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        /* CSS untuk conditional field animation */
        .conditional-field {
            margin-top: 10px;
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* CSS untuk tombol */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-right: 10px;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        /* CSS untuk alert */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <h2><i class="fas fa-school"></i> Inventaris Sekolah</h2>
            </div>
            <div class="user-info">
                <img src="../../assets/images/user.png" alt="User">
                <div>
                    <h3><?php echo isset($user_data['nama']) ? htmlspecialchars($user_data['nama']) : 'Admin'; ?></h3>
                    <p><?php echo isset($user_data['role']) ? ucfirst($user_data['role']) : 'Admin'; ?></p>
                </div>
            </div>
            <ul class="nav-menu">
                <li><a href="../../index.php?page=dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="../../index.php?page=manajemen_user"><i class="fas fa-users"></i> Manajemen User</a></li>
                <li><a href="../../index.php?page=manajemen_barang"><i class="fas fa-warehouse"></i> Manajemen Barang</a></li>
                <li><a href="../../index.php?page=manajemen_peminjaman"><i class="fas fa-clipboard-check"></i> Manajemen Peminjaman</a></li>
                <li><a href="../../index.php?page=manajemen_kerusakan"><i class="fas fa-wrench"></i> Manajemen Kerusakan</a></li>
                <li><a href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="datetime" id="datetime"></div>
            </div>
            
            <div class="content">
                <h2>Edit User</h2>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?id=<?php echo $user_id; ?>">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <div class="input-group">
                            <i class="fas fa-user"></i>
                            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-group">
                            <i class="fas fa-user"></i>
                            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password (Kosongkan jika tidak ingin mengubah)</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="role">Role</label>
                        <div class="input-group">
                            <i class="fas fa-user-tag"></i>
                            <select name="role" id="role" required onchange="showConditionalField()">
                                <option value="">Pilih Role</option>
                                <option value="siswa" <?php echo $user['role'] == 'siswa' ? 'selected' : ''; ?>>Siswa</option>
                                <option value="wali_kelas" <?php echo $user['role'] == 'wali_kelas' ? 'selected' : ''; ?>>Wali Kelas</option>
                                <option value="laboran" <?php echo $user['role'] == 'laboran' ? 'selected' : ''; ?>>Penjaga Lab</option>
                                <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Field untuk Siswa -->
                    <div id="siswa-field" class="conditional-field" style="display: <?php echo $user['role'] == 'siswa' ? 'block' : 'none'; ?>;">
                        <div class="form-group">
                            <label for="kelas_id">Kelas</label>
                            <div class="input-group">
                                <i class="fas fa-school"></i>
                                <select name="kelas_id" id="kelas_id">
                                    <option value="">Pilih Kelas</option>
                                    <?php foreach ($kelas as $k): ?>
                                        <option value="<?php echo $k['id']; ?>" <?php echo $user['kelas_id'] == $k['id'] ? 'selected' : ''; ?>><?php echo $k['nama']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Field untuk Wali Kelas -->
                    <div id="wali_kelas-field" class="conditional-field" style="display: <?php echo $user['role'] == 'wali_kelas' ? 'block' : 'none'; ?>;">
                        <div class="form-group">
                            <label for="wali_kelas_id">Wali Kelas Pengampu</label>
                            <div class="input-group">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <select name="kelas_id" id="wali_kelas_id">
                                    <option value="">Pilih Kelas</option>
                                    <?php foreach ($kelas as $k): ?>
                                        <option value="<?php echo $k['id']; ?>" <?php echo $user['kelas_id'] == $k['id'] ? 'selected' : ''; ?>><?php echo $k['nama']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Field untuk Penjaga Lab -->
                    <div id="laboran-field" class="conditional-field" style="display: <?php echo $user['role'] == 'laboran' ? 'block' : 'none'; ?>;">
                        <div class="form-group">
                            <label for="lab_id">Laboratorium</label>
                            <div class="input-group">
                                <i class="fas fa-flask"></i>
                                <select name="lab_id" id="lab_id">
                                    <option value="">Pilih Lab</option>
                                    <?php foreach ($lab as $l): ?>
                                        <option value="<?php echo $l['id']; ?>" <?php echo $user['lab_id'] == $l['id'] ? 'selected' : ''; ?>><?php echo $l['nama']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="../../index.php?page=manajemen_user" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../../assets/js/script.js"></script>
    <script>
        // Show conditional fields based on selected role
        function showConditionalField() {
            const role = document.getElementById('role').value;
            
            // Hide all conditional fields
            document.getElementById('siswa-field').style.display = 'none';
            document.getElementById('wali_kelas-field').style.display = 'none';
            document.getElementById('laboran-field').style.display = 'none';
            
            // Show relevant field based on role
            if (role === 'siswa') {
                document.getElementById('siswa-field').style.display = 'block';
            } else if (role === 'wali_kelas') {
                document.getElementById('wali_kelas-field').style.display = 'block';
            } else if (role === 'laboran') {
                document.getElementById('laboran-field').style.display = 'block';
            }
        }
        
        // Initialize conditional fields on page load
        document.addEventListener('DOMContentLoaded', function() {
            showConditionalField();
        });
    </script>
</body>
</html>