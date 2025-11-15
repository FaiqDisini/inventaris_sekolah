<?php
require_once 'config/database.php';

// Proses update status laporan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_laporan'])) {
    $laporan_id = $_POST['laporan_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE laporan_kerusakan SET status = ? WHERE id = ?");
    $stmt->execute([$status, $laporan_id]);
    
    // Jika status selesai, update kondisi barang menjadi baik
    if ($status == 'selesai') {
        $stmt = $conn->prepare("UPDATE barang b JOIN laporan_kerusakan lk ON b.id = lk.barang_id SET b.kondisi = 'baik' WHERE lk.id = ?");
        $stmt->execute([$laporan_id]);
    }
    
    echo '<div class="alert alert-success">Laporan berhasil diperbarui!</div>';
}

// Get semua laporan kerusakan
 $stmt = $conn->query("SELECT lk.*, 
    b.nama as nama_barang,
    u.nama as nama_pelapor,
    CASE 
        WHEN b.lokasi_type = 'kelas' THEN (SELECT nama FROM kelas WHERE id = b.lokasi_id)
        WHEN b.lokasi_type = 'lab' THEN (SELECT nama FROM laboratorium WHERE id = b.lokasi_id)
    END as nama_lokasi
    FROM laporan_kerusakan lk 
    JOIN barang b ON lk.barang_id = b.id 
    JOIN users u ON lk.user_id = u.id 
    ORDER BY lk.created_at DESC");
 $laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get laporan pending
 $stmt = $conn->query("SELECT COUNT(*) as total FROM laporan_kerusakan WHERE status = 'pending'");
 $laporan_pending = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get laporan diproses
 $stmt = $conn->query("SELECT COUNT(*) as total FROM laporan_kerusakan WHERE status = 'diproses'");
 $laporan_diproses = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<h2>Manajemen Kerusakan & Perbaikan</h2>

<div class="dashboard">
    <div class="card">
        <div class="card-icon orange"><i class="fas fa-clipboard-list"></i></div>
        <div class="card-info">
            <h3><?php echo $laporan_pending; ?></h3>
            <p>Laporan Pending</p>
        </div>
    </div>
    
    <div class="card">
        <div class="card-icon blue"><i class="fas fa-tools"></i></div>
        <div class="card-info">
            <h3><?php echo $laporan_diproses; ?></h3>
            <p>Sedang Diproses</p>
        </div>
    </div>
</div>

<h3>Semua Laporan Kerusakan</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Pelapor</th>
                <th>Barang</th>
                <th>Lokasi</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($laporan) > 0): ?>
                <?php foreach ($laporan as $item): ?>
                    <tr>
                        <td><?php echo $item['nama_pelapor']; ?></td>
                        <td><?php echo $item['nama_barang']; ?></td>
                        <td><?php echo $item['nama_lokasi']; ?></td>
                        <td><?php echo $item['keterangan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($item['created_at'])); ?></td>
                        <td><span class="status status-<?php echo $item['status']; ?>"><?php echo ucfirst($item['status']); ?></span></td>
                        <td>
                            <?php if ($item['status'] == 'pending'): ?>
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="update_laporan" value="1">
                                    <input type="hidden" name="laporan_id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="status" value="diproses">
                                    <button type="submit" class="btn btn-primary btn-sm">Proses</button>
                                </form>
                            <?php elseif ($item['status'] == 'diproses'): ?>
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="update_laporan" value="1">
                                    <input type="hidden" name="laporan_id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="btn btn-success btn-sm">Selesai</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Tidak ada laporan kerusakan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>