<?php
require_once 'config/database.php';

// Proses update status peminjaman
if (isset($_GET['action']) && isset($_GET['id'])) {
    $peminjaman_id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'kembali') {
        $stmt = $conn->prepare("UPDATE peminjaman SET status = 'dikembalikan', tanggal_pengembalian = CURDATE() WHERE id = ?");
        $stmt->execute([$peminjaman_id]);
        echo '<div class="alert alert-success">Peminjaman telah ditandai dikembalikan!</div>';
    } elseif ($action == 'terlambat') {
        $stmt = $conn->prepare("UPDATE peminjaman SET status = 'terlambat' WHERE id = ?");
        $stmt->execute([$peminjaman_id]);
        echo '<div class="alert alert-warning">Peminjaman ditandai terlambat!</div>';
    }
}

// Get semua peminjaman
 $stmt = $conn->query("SELECT p.*, 
    b.nama as nama_barang,
    u.nama as nama_peminjam,
    CASE 
        WHEN b.lokasi_type = 'kelas' THEN (SELECT nama FROM kelas WHERE id = b.lokasi_id)
        WHEN b.lokasi_type = 'lab' THEN (SELECT nama FROM laboratorium WHERE id = b.lokasi_id)
    END as nama_lokasi
    FROM peminjaman p 
    JOIN barang b ON p.barang_id = b.id 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC");
 $peminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get peminjaman aktif
 $stmt = $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE status IN ('pending', 'disetujui', 'dipinjam')");
 $peminjaman_aktif = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get peminjaman terlambat
 $stmt = $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam' AND tanggal_kembali < CURDATE()");
 $peminjaman_terlambat = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<h2>Manajemen Peminjaman</h2>

<div class="dashboard">
    <div class="card">
        <div class="card-icon orange"><i class="fas fa-hand-holding"></i></div>
        <div class="card-info">
            <h3><?php echo $peminjaman_aktif; ?></h3>
            <p>Peminjaman Aktif</p>
        </div>
    </div>
    
    <div class="card">
        <div class="card-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="card-info">
            <h3><?php echo $peminjaman_terlambat; ?></h3>
            <p>Peminjaman Terlambat</p>
        </div>
    </div>
</div>

<h3>Semua Peminjaman</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Barang</th>
                <th>Lokasi</th>
                <th>Jumlah</th>
                <th>Keperluan</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Tanggal Pengembalian</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($peminjaman) > 0): ?>
                <?php foreach ($peminjaman as $item): ?>
                    <tr>
                        <td><?php echo $item['nama_peminjam']; ?></td>
                        <td><?php echo $item['nama_barang']; ?></td>
                        <td><?php echo $item['nama_lokasi']; ?></td>
                        <td><?php echo $item['jumlah']; ?></td>
                        <td><?php echo $item['keperluan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($item['tanggal_pinjam'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($item['tanggal_kembali'])); ?></td>
                        <td><?php echo $item['tanggal_pengembalian'] ? date('d/m/Y', strtotime($item['tanggal_pengembalian'])) : '-'; ?></td>
                        <td><span class="status status-<?php echo $item['status']; ?>"><?php echo ucfirst($item['status']); ?></span></td>
                        <td>
                            <?php if ($item['status'] == 'dipinjam'): ?>
                                <a href="index.php?page=manajemen_peminjaman&action=kembali&id=<?php echo $item['id']; ?>" class="btn btn-success btn-sm">Dikembalikan</a>
                                <?php if ($item['tanggal_kembali'] < date('Y-m-d')): ?>
                                    <a href="index.php?page=manajemen_peminjaman&action=terlambat&id=<?php echo $item['id']; ?>" class="btn btn-warning btn-sm">Terlambat</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10">Tidak ada data peminjaman</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>