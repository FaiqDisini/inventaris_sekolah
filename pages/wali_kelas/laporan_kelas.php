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

// Get barang kelas
 $stmt = $conn->prepare("SELECT * FROM barang WHERE lokasi_id = ? AND lokasi_type = 'kelas'");
 $stmt->execute([$kelas_id]);
 $barang_kelas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get laporan kerusakan
 $stmt = $conn->prepare("SELECT lk.*, b.nama as nama_barang, u.nama as nama_siswa FROM laporan_kerusakan lk JOIN barang b ON lk.barang_id = b.id JOIN users u ON lk.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'kelas' ORDER BY lk.created_at DESC");
 $stmt->execute([$kelas_id]);
 $laporan_kerusakan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Laporan Data Kelas <?php echo $nama_kelas; ?></h2>

<h3>Daftar Barang di Kelas</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kondisi</th>
                <th>Stok</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($barang_kelas) > 0): ?>
                <?php foreach ($barang_kelas as $barang): ?>
                    <tr>
                        <td><?php echo $barang['nama']; ?></td>
                        <td><span class="status status-<?php echo $barang['kondisi']; ?>"><?php echo ucfirst($barang['kondisi']); ?></span></td>
                        <td><?php echo $barang['stok']; ?></td>
                        <td><?php echo $barang['keterangan']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Tidak ada barang di kelas ini</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<h3>Laporan Kerusakan</h3>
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
            <?php if (count($laporan_kerusakan) > 0): ?>
                <?php foreach ($laporan_kerusakan as $laporan): ?>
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

<div style="margin-top: 20px;">
    <button class="btn btn-primary" onclick="window.print()">Cetak Laporan</button>
</div>