<?php
require_once 'config/database.php';

// Dashboard Siswa
if ($role == 'siswa') {
    // Get kelas_id
    $stmt = $conn->prepare("SELECT kelas_id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
    $kelas_id = $user_data['kelas_id'];
    
    // Get nama kelas
    $stmt = $conn->prepare("SELECT nama FROM kelas WHERE id = ?");
    $stmt->execute([$kelas_id]);
    $kelas_data = $stmt->fetch(PDO::FETCH_ASSOC);
    $nama_kelas = $kelas_data['nama'];
    
    // Total barang di kelas
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM barang WHERE lokasi_id = ? AND lokasi_type = 'kelas'");
    $stmt->execute([$kelas_id]);
    $total_barang_kelas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Barang baik di kelas
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM barang WHERE lokasi_id = ? AND lokasi_type = 'kelas' AND kondisi = 'baik'");
    $stmt->execute([$kelas_id]);
    $barang_baik = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Barang rusak di kelas
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM barang WHERE lokasi_id = ? AND lokasi_type = 'kelas' AND kondisi != 'baik'");
    $stmt->execute([$kelas_id]);
    $barang_rusak = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Peminjaman aktif
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM peminjaman WHERE user_id = ? AND status IN ('pending', 'disetujui', 'dipinjam')");
    $stmt->execute([$user_id]);
    $peminjaman_aktif = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Laporan kerusakan pending
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan_kerusakan WHERE user_id = ? AND status = 'pending'");
    $stmt->execute([$user_id]);
    $laporan_pending = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo '<h2>Dashboard Siswa - Kelas ' . $nama_kelas . '</h2>';
    echo '<div class="dashboard">';
    echo '<div class="card">';
    echo '<div class="card-icon blue"><i class="fas fa-boxes"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $total_barang_kelas . '</h3>';
    echo '<p>Total Barang Kelas</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon green"><i class="fas fa-check-circle"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $barang_baik . '</h3>';
    echo '<p>Barang Baik</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon red"><i class="fas fa-exclamation-triangle"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $barang_rusak . '</h3>';
    echo '<p>Barang Rusak</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon orange"><i class="fas fa-hand-holding"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $peminjaman_aktif . '</h3>';
    echo '<p>Peminjaman Aktif</p>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    
    echo '<h3>Riwayat Peminjaman Terakhir</h3>';
    echo '<div class="table-container">';
    echo '<table>';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Barang</th>';
    echo '<th>Jumlah</th>';
    echo '<th>Tanggal Pinjam</th>';
    echo '<th>Tanggal Kembali</th>';
    echo '<th>Status</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    $stmt = $conn->prepare("SELECT p.*, b.nama as nama_barang FROM peminjaman p JOIN barang b ON p.barang_id = b.id WHERE p.user_id = ? ORDER BY p.created_at DESC LIMIT 5");
    $stmt->execute([$user_id]);
    $peminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($peminjaman) > 0) {
        foreach ($peminjaman as $row) {
            echo '<tr>';
            echo '<td>' . $row['nama_barang'] . '</td>';
            echo '<td>' . $row['jumlah'] . '</td>';
            echo '<td>' . date('d/m/Y', strtotime($row['tanggal_pinjam'])) . '</td>';
            echo '<td>' . date('d/m/Y', strtotime($row['tanggal_kembali'])) . '</td>';
            echo '<td><span class="status status-' . $row['status'] . '">' . ucfirst($row['status']) . '</span></td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="5">Tidak ada data peminjaman</td></tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}

// Dashboard Wali Kelas
elseif ($role == 'wali_kelas') {
    // Get kelas_id
    $stmt = $conn->prepare("SELECT kelas_id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
    $kelas_id = $user_data['kelas_id'];
    
    // Get nama kelas
    $stmt = $conn->prepare("SELECT nama FROM kelas WHERE id = ?");
    $stmt->execute([$kelas_id]);
    $kelas_data = $stmt->fetch(PDO::FETCH_ASSOC);
    $nama_kelas = $kelas_data['nama'];
    
    // Total barang di kelas
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM barang WHERE lokasi_id = ? AND lokasi_type = 'kelas'");
    $stmt->execute([$kelas_id]);
    $total_barang_kelas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Barang baik di kelas
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM barang WHERE lokasi_id = ? AND lokasi_type = 'kelas' AND kondisi = 'baik'");
    $stmt->execute([$kelas_id]);
    $barang_baik = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Barang rusak di kelas
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM barang WHERE lokasi_id = ? AND lokasi_type = 'kelas' AND kondisi != 'baik'");
    $stmt->execute([$kelas_id]);
    $barang_rusak = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Laporan kerusakan pending
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan_kerusakan lk JOIN barang b ON lk.barang_id = b.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'kelas' AND lk.status = 'pending'");
    $stmt->execute([$kelas_id]);
    $laporan_pending = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo '<h2>Dashboard Wali Kelas - Kelas ' . $nama_kelas . '</h2>';
    echo '<div class="dashboard">';
    echo '<div class="card">';
    echo '<div class="card-icon blue"><i class="fas fa-boxes"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $total_barang_kelas . '</h3>';
    echo '<p>Total Barang Kelas</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon green"><i class="fas fa-check-circle"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $barang_baik . '</h3>';
    echo '<p>Barang Baik</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon red"><i class="fas fa-exclamation-triangle"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $barang_rusak . '</h3>';
    echo '<p>Barang Rusak</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon orange"><i class="fas fa-clipboard-list"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $laporan_pending . '</h3>';
    echo '<p>Laporan Pending</p>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    
    echo '<h3>Distribusi Barang per Jenis</h3>';
    echo '<div class="table-container">';
    echo '<table>';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Jenis Barang</th>';
    echo '<th>Total</th>';
    echo '<th>Baik</th>';
    echo '<th>Rusak</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    // Group by jenis barang (using nama as proxy for jenis)
    $stmt = $conn->prepare("SELECT 
        SUBSTRING_INDEX(nama, ' ', 1) as jenis,
        COUNT(*) as total,
        SUM(CASE WHEN kondisi = 'baik' THEN 1 ELSE 0 END) as baik,
        SUM(CASE WHEN kondisi != 'baik' THEN 1 ELSE 0 END) as rusak
        FROM barang 
        WHERE lokasi_id = ? AND lokasi_type = 'kelas'
        GROUP BY jenis
        ORDER BY total DESC");
    $stmt->execute([$kelas_id]);
    $jenis_barang = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($jenis_barang) > 0) {
        foreach ($jenis_barang as $row) {
            echo '<tr>';
            echo '<td>' . ucfirst($row['jenis']) . '</td>';
            echo '<td>' . $row['total'] . '</td>';
            echo '<td>' . $row['baik'] . '</td>';
            echo '<td>' . $row['rusak'] . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="4">Tidak ada data barang</td></tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}

// Dashboard Laboran
elseif ($role == 'laboran') {
    // Get lab_id
    $stmt = $conn->prepare("SELECT lab_id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
    $lab_id = $user_data['lab_id'];
    
    // Get nama lab
    $stmt = $conn->prepare("SELECT nama FROM laboratorium WHERE id = ?");
    $stmt->execute([$lab_id]);
    $lab_data = $stmt->fetch(PDO::FETCH_ASSOC);
    $nama_lab = $lab_data['nama'];
    
    // Total barang di lab
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM barang WHERE lokasi_id = ? AND lokasi_type = 'lab'");
    $stmt->execute([$lab_id]);
    $total_barang_lab = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Stok tersedia
    $stmt = $conn->prepare("SELECT SUM(stok) as total FROM barang WHERE lokasi_id = ? AND lokasi_type = 'lab' AND kondisi = 'baik'");
    $stmt->execute([$lab_id]);
    $stok_tersedia = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Barang sedang dipinjam
    $stmt = $conn->prepare("SELECT SUM(p.jumlah) as total FROM peminjaman p JOIN barang b ON p.barang_id = b.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' AND p.status = 'dipinjam'");
    $stmt->execute([$lab_id]);
    $barang_dipinjam = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Permintaan peminjaman pending
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM peminjaman p JOIN barang b ON p.barang_id = b.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' AND p.status = 'pending'");
    $stmt->execute([$lab_id]);
    $permintaan_pending = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Laporan kerusakan pending
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan_kerusakan lk JOIN barang b ON lk.barang_id = b.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' AND lk.status = 'pending'");
    $stmt->execute([$lab_id]);
    $laporan_pending = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo '<h2>Dashboard Penjaga Lab - ' . $nama_lab . '</h2>';
    echo '<div class="dashboard">';
    echo '<div class="card">';
    echo '<div class="card-icon blue"><i class="fas fa-flask"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $total_barang_lab . '</h3>';
    echo '<p>Total Barang Lab</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon green"><i class="fas fa-warehouse"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $stok_tersedia . '</h3>';
    echo '<p>Stok Tersedia</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon orange"><i class="fas fa-hand-holding"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $barang_dipinjam . '</h3>';
    echo '<p>Barang Dipinjam</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon red"><i class="fas fa-clipboard-list"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $permintaan_pending . '</h3>';
    echo '<p>Permintaan Pending</p>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    
    echo '<h3>Permintaan Peminjaman Terbaru</h3>';
    echo '<div class="table-container">';
    echo '<table>';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Siswa</th>';
    echo '<th>Barang</th>';
    echo '<th>Jumlah</th>';
    echo '<th>Tanggal Pinjam</th>';
    echo '<th>Keperluan</th>';
    echo '<th>Status</th>';
    echo '<th>Aksi</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    $stmt = $conn->prepare("SELECT p.*, b.nama as nama_barang, u.nama as nama_siswa FROM peminjaman p JOIN barang b ON p.barang_id = b.id JOIN users u ON p.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' AND p.status = 'pending' ORDER BY p.created_at DESC LIMIT 5");
    $stmt->execute([$lab_id]);
    $permintaan = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($permintaan) > 0) {
        foreach ($permintaan as $row) {
            echo '<tr>';
            echo '<td>' . $row['nama_siswa'] . '</td>';
            echo '<td>' . $row['nama_barang'] . '</td>';
            echo '<td>' . $row['jumlah'] . '</td>';
            echo '<td>' . date('d/m/Y', strtotime($row['tanggal_pinjam'])) . '</td>';
            echo '<td>' . substr($row['keperluan'], 0, 30) . '...</td>';
            echo '<td><span class="status status-' . $row['status'] . '">' . ucfirst($row['status']) . '</span></td>';
            echo '<td>';
            echo '<a href="index.php?page=peminjaman_lab&action=approve&id=' . $row['id'] . '" class="btn btn-success btn-sm">Setujui</a> ';
            echo '<a href="index.php?page=peminjaman_lab&action=reject&id=' . $row['id'] . '" class="btn btn-danger btn-sm">Tolak</a>';
            echo '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="7">Tidak ada permintaan peminjaman</td></tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}

// Dashboard Admin
elseif ($role == 'admin') {
    // Total barang sekolah
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM barang");
    $stmt->execute();
    $total_barang = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Barang rusak sekolah
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM barang WHERE kondisi != 'baik'");
    $stmt->execute();
    $barang_rusak = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Stok per lokasi
    $stmt = $conn->prepare("SELECT 
        CASE 
            WHEN lokasi_type = 'kelas' THEN (SELECT nama FROM kelas WHERE id = lokasi_id)
            WHEN lokasi_type = 'lab' THEN (SELECT nama FROM laboratorium WHERE id = lokasi_id)
        END as lokasi,
        lokasi_type,
        SUM(stok) as total_stok
        FROM barang 
        GROUP BY lokasi_type, lokasi_id
        ORDER BY lokasi_type, lokasi");
    $stmt->execute();
    $stok_lokasi = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Jumlah peminjaman aktif
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM peminjaman WHERE status IN ('pending', 'disetujui', 'dipinjam')");
    $stmt->execute();
    $peminjaman_aktif = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Laporan kerusakan pending
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan_kerusakan WHERE status = 'pending'");
    $stmt->execute();
    $laporan_pending = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo '<h2>Dashboard Admin</h2>';
    echo '<div class="dashboard">';
    echo '<div class="card">';
    echo '<div class="card-icon blue"><i class="fas fa-warehouse"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $total_barang . '</h3>';
    echo '<p>Total Barang Sekolah</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon red"><i class="fas fa-exclamation-triangle"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $barang_rusak . '</h3>';
    echo '<p>Barang Rusak</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon orange"><i class="fas fa-hand-holding"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $peminjaman_aktif . '</h3>';
    echo '<p>Peminjaman Aktif</p>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="card">';
    echo '<div class="card-icon green"><i class="fas fa-clipboard-list"></i></div>';
    echo '<div class="card-info">';
    echo '<h3>' . $laporan_pending . '</h3>';
    echo '<p>Laporan Pending</p>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    
    echo '<h3>Stok per Lokasi</h3>';
    echo '<div class="table-container">';
    echo '<table>';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Lokasi</th>';
    echo '<th>Tipe</th>';
    echo '<th>Total Stok</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    if (count($stok_lokasi) > 0) {
        foreach ($stok_lokasi as $row) {
            echo '<tr>';
            echo '<td>' . $row['lokasi'] . '</td>';
            echo '<td>' . ucfirst($row['lokasi_type']) . '</td>';
            echo '<td>' . $row['total_stok'] . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="3">Tidak ada data stok</td></tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}
?>