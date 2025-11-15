<?php
require_once 'config/database.php';

// Proses pengajuan peminjaman
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $barang_id = $_POST['barang_id'];
    $jumlah = $_POST['jumlah'];
    $keperluan = $_POST['keperluan'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    
    $stmt = $conn->prepare("INSERT INTO peminjaman (user_id, barang_id, jumlah, keperluan, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$user_id, $barang_id, $jumlah, $keperluan, $tanggal_pinjam, $tanggal_kembali]);
    
    echo '<div class="alert alert-success">Pengajuan peminjaman berhasil dikirim!</div>';
}

// Get barang lab
 $stmt = $conn->prepare("SELECT b.*, l.nama as nama_lab FROM barang b JOIN laboratorium l ON b.lokasi_id = l.id WHERE b.lokasi_type = 'lab' AND b.kondisi = 'baik' AND b.stok > 0");
 $stmt->execute();
 $barang_lab = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get riwayat peminjaman
 $stmt = $conn->prepare("SELECT p.*, b.nama as nama_barang FROM peminjaman p JOIN barang b ON p.barang_id = b.id WHERE p.user_id = ? ORDER BY p.created_at DESC");
 $stmt->execute([$user_id]);
 $riwayat_peminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Peminjaman Barang Laboratorium</h2>

<form method="POST" action="">
    <div class="form-group">
        <label for="barang_id">Pilih Barang</label>
        <select name="barang_id" id="barang_id" required>
            <option value="">Pilih Barang</option>
            <?php foreach ($barang_lab as $barang): ?>
                <option value="<?php echo $barang['id']; ?>"><?php echo $barang['nama']; ?> (Stok: <?php echo $barang['stok']; ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="jumlah">Jumlah</label>
        <input type="number" id="jumlah" name="jumlah" min="1" required>
    </div>
    
    <div class="form-group">
        <label for="keperluan">Keperluan Peminjaman</label>
        <textarea name="keperluan" id="keperluan" required></textarea>
    </div>
    
    <div class="form-group">
        <label for="tanggal_pinjam">Tanggal Pinjam</label>
        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required>
    </div>
    
    <div class="form-group">
        <label for="tanggal_kembali">Tanggal Kembali</label>
        <input type="date" id="tanggal_kembali" name="tanggal_kembali" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
</form>

<h3>Riwayat Peminjaman</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Keperluan</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($riwayat_peminjaman) > 0): ?>
                <?php foreach ($riwayat_peminjaman as $peminjaman): ?>
                    <tr>
                        <td><?php echo $peminjaman['nama_barang']; ?></td>
                        <td><?php echo $peminjaman['jumlah']; ?></td>
                        <td><?php echo $peminjaman['keperluan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($peminjaman['tanggal_pinjam'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($peminjaman['tanggal_kembali'])); ?></td>
                        <td><span class="status status-<?php echo $peminjaman['status']; ?>"><?php echo ucfirst($peminjaman['status']); ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Tidak ada riwayat peminjaman</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>