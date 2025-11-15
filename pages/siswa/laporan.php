<?php
require_once 'config/database.php';

// Proses laporan kerusakan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $barang_id = $_POST['barang_id'];
    $keterangan = $_POST['keterangan'];
    
    $stmt = $conn->prepare("INSERT INTO laporan_kerusakan (user_id, barang_id, keterangan, status) VALUES (?, ?, ?, 'pending')");
    $stmt->execute([$user_id, $barang_id, $keterangan]);
    
    echo '<div class="alert alert-success">Laporan kerusakan berhasil dikirim!</div>';
}

// Get kelas_id
 $stmt = $conn->prepare("SELECT kelas_id FROM users WHERE id = ?");
 $stmt->execute([$user_id]);
 $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
 $kelas_id = $user_data['kelas_id'];

// Get barang di kelas siswa
 $stmt = $conn->prepare("SELECT * FROM barang WHERE lokasi_id = ? AND lokasi_type = 'kelas'");
 $stmt->execute([$kelas_id]);
 $barang_kelas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get riwayat laporan
 $stmt = $conn->prepare("SELECT lk.*, b.nama as nama_barang FROM laporan_kerusakan lk JOIN barang b ON lk.barang_id = b.id WHERE lk.user_id = ? ORDER BY lk.created_at DESC");
 $stmt->execute([$user_id]);
 $riwayat_laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Lapor Kerusakan Barang</h2>

<form method="POST" action="">
    <div class="form-group">
        <label for="barang_id">Pilih Barang yang Rusak</label>
        <select name="barang_id" id="barang_id" required>
            <option value="">Pilih Barang</option>
            <?php foreach ($barang_kelas as $barang): ?>
                <option value="<?php echo $barang['id']; ?>"><?php echo $barang['nama']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="keterangan">Keterangan Kerusakan</label>
        <textarea name="keterangan" id="keterangan" required></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Kirim Laporan</button>
</form>

<h3>Riwayat Laporan Kerusakan</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Barang</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($riwayat_laporan) > 0): ?>
                <?php foreach ($riwayat_laporan as $laporan): ?>
                    <tr>
                        <td><?php echo $laporan['nama_barang']; ?></td>
                        <td><?php echo $laporan['keterangan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($laporan['created_at'])); ?></td>
                        <td><span class="status status-<?php echo $laporan['status']; ?>"><?php echo ucfirst($laporan['status']); ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Tidak ada riwayat laporan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>