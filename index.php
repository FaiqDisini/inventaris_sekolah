<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';
 $user_id = $_SESSION['user_id'];
 $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
 $stmt->execute([$user_id]);
 $user = $stmt->fetch(PDO::FETCH_ASSOC);

 $role = $user['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris Sekolah</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <h2><i class="fas fa-school"></i> Inventaris Sekolah</h2>
            </div>
            <div class="user-info">
                <img src="assets/images/user.png" alt="User">
                <div>
                    <h3><?php echo $user['nama']; ?></h3>
                    <p><?php echo ucfirst($role); ?></p>
                </div>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php?page=dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                
                <?php if ($role == 'siswa'): ?>
                    <li><a href="index.php?page=inventaris"><i class="fas fa-boxes"></i> Daftar Inventaris</a></li>
                    <li><a href="index.php?page=peminjaman"><i class="fas fa-hand-holding"></i> Peminjaman Lab</a></li>
                    <li><a href="index.php?page=laporan"><i class="fas fa-exclamation-triangle"></i> Lapor Kerusakan</a></li>
                    <li><a href="index.php?page=profil"><i class="fas fa-user"></i> Profil</a></li>
                <?php endif; ?>
                
                <?php if ($role == 'wali_kelas'): ?>
                    <li><a href="index.php?page=barang_kelas"><i class="fas fa-couch"></i> Barang Kelas</a></li>
                    <li><a href="index.php?page=verifikasi"><i class="fas fa-check-circle"></i> Verifikasi Kerusakan</a></li>
                    <li><a href="index.php?page=laporan_kelas"><i class="fas fa-file-alt"></i> Laporan Kelas</a></li>
                <?php endif; ?>
                
                <?php if ($role == 'laboran'): ?>
                    <li><a href="index.php?page=barang_lab"><i class="fas fa-flask"></i> Barang Lab</a></li>
                    <li><a href="index.php?page=peminjaman_lab"><i class="fas fa-exchange-alt"></i> Peminjaman Lab</a></li>
                    <li><a href="index.php?page=kerusakan_lab"><i class="fas fa-tools"></i> Kerusakan Lab</a></li>
                    <li><a href="index.php?page=laporan_lab"><i class="fas fa-clipboard-list"></i> Laporan Lab</a></li>
                <?php endif; ?>
                
                <?php if ($role == 'admin'): ?>
                    <li><a href="index.php?page=manajemen_user"><i class="fas fa-users"></i> Manajemen User</a></li>
                    <li><a href="index.php?page=manajemen_barang"><i class="fas fa-warehouse"></i> Manajemen Barang</a></li>
                    <li><a href="index.php?page=manajemen_peminjaman"><i class="fas fa-clipboard-check"></i> Manajemen Peminjaman</a></li>
                    <li><a href="index.php?page=manajemen_kerusakan"><i class="fas fa-wrench"></i> Manajemen Kerusakan</a></li>
                <?php endif; ?>
                
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="datetime" id="datetime"></div>
            </div>
            
            <div class="content">
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
                
                switch ($page) {
                    case 'dashboard':
                        include 'pages/dashboard.php';
                        break;
                    case 'inventaris':
                        include 'pages/siswa/inventaris.php';
                        break;
                    case 'peminjaman':
                        include 'pages/siswa/peminjaman.php';
                        break;
                    case 'laporan':
                        include 'pages/siswa/laporan.php';
                        break;
                    case 'profil':
                        include 'pages/siswa/profil.php';
                        break;
                    case 'barang_kelas':
                        include 'pages/wali_kelas/barang_kelas.php';
                        break;
                    case 'verifikasi':
                        include 'pages/wali_kelas/verifikasi.php';
                        break;
                    case 'laporan_kelas':
                        include 'pages/wali_kelas/laporan_kelas.php';
                        break;
                    case 'barang_lab':
                        include 'pages/laboran/barang_lab.php';
                        break;
                    case 'peminjaman_lab':
                        include 'pages/laboran/peminjaman_lab.php';
                        break;
                    case 'kerusakan_lab':
                        include 'pages/laboran/kerusakan_lab.php';
                        break;
                    case 'laporan_lab':
                        include 'pages/laboran/laporan_lab.php';
                        break;
                    case 'manajemen_user':
                        include 'pages/admin/manajemen_user.php';
                        break;
                    case 'manajemen_barang':
                        include 'pages/admin/manajemen_barang.php';
                        break;
                    case 'manajemen_peminjaman':
                        include 'pages/admin/manajemen_peminjaman.php';
                        break;
                    case 'manajemen_kerusakan':
                        include 'pages/admin/manajemen_kerusakan.php';
                        break;
                    default:
                        include 'pages/dashboard.php';
                }
                ?>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>