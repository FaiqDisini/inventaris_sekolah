<?php
require_once 'config/database.php';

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

// Proses verifikasi laporan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $laporan_id = $_POST['laporan_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE laporan_kerusakan SET status = ? WHERE id = ?");
    $stmt->execute([$status, $laporan_id]);
    
    echo '<div class="alert alert-success">Laporan berhasil diperbarui!</div>';
}

// Get laporan kerusakan pending
 $stmt = $conn->prepare("SELECT lk.*, b.nama as nama_barang, u.nama as nama_siswa FROM laporan_kerusakan lk JOIN barang b ON lk.barang_id = b.id JOIN users u ON lk.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'kelas' AND lk.status = 'pending'");
 $stmt->execute([$kelas_id]);
 $laporan_pending = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get semua laporan kerusakan
 $stmt = $conn->prepare("SELECT lk.*, b.nama as nama_barang, u.nama as nama_siswa FROM laporan_kerusakan lk JOIN barang b ON lk.barang_id = b.id JOIN users u ON lk.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'kelas' ORDER BY lk.created_at DESC");
 $stmt->execute([$kelas_id]);
 $semua_laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Verifikasi Kerusakan - Kelas <?php echo $nama_kelas; ?></h2>

<h3>Laporan Kerusakan Pending</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Barang</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($laporan_pending) > 0): ?>
                <?php foreach ($laporan_pending as $laporan): ?>
                    <tr>
                        <td><?php echo $laporan['nama_siswa']; ?></td>
                        <td><?php echo $laporan['nama_barang']; ?></td>
                        <td><?php echo $laporan['keterangan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($laporan['created_at'])); ?></td>
                        <td>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="laporan_id" value="<?php echo $laporan['id']; ?>">
                                <input type="hidden" name="status" value="diverifikasi">
                                <button type="submit" class="btn btn-success btn-sm">Valid</button>
                            </form>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="laporan_id" value="<?php echo $laporan['id']; ?>">
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="btn btn-danger btn-sm">Tidak Valid</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Tidak ada laporan kerusakan pending</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<h3>Semua Laporan Kerusakan</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Barang</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($semua_laporan) > 0): ?>
                <?php foreach ($semua_laporan as $laporan): ?>
                    <tr>
                        <td><?php echo $laporan['nama_siswa']; ?></td>
                        <td><?php echo $laporan['nama_barang']; ?></td>
                        <td><?php echo $laporan['keterangan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($laporan['created_at'])); ?></td>
                        <td><span class="status status-<?php echo $laporan['status']; ?>"><?php echo ucfirst($laporan['status']); ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Tidak ada laporan kerusakan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>