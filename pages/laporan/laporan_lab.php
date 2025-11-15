<?php
require_once 'config/database.php';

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

// Get barang lab
 $stmt = $conn->prepare("SELECT * FROM barang WHERE lokasi_id = ? AND lokasi_type = 'lab'");
 $stmt->execute([$lab_id]);
 $barang_lab = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get riwayat peminjaman
 $stmt = $conn->prepare("SELECT p.*, b.nama as nama_barang, u.nama as nama_siswa FROM peminjaman p JOIN barang b ON p.barang_id = b.id JOIN users u ON p.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' ORDER BY p.created_at DESC");
 $stmt->execute([$lab_id]);
 $riwayat_peminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get laporan kerusakan
 $stmt = $conn->prepare("SELECT lk.*, b.nama as nama_barang, u.nama as nama_pelapor FROM laporan_kerusakan lk JOIN barang b ON lk.barang_id = b.id JOIN users u ON lk.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' ORDER BY lk.created_at DESC");
 $stmt->execute([$lab_id]);
 $laporan_kerusakan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Laporan Inventaris Lab - <?php echo $nama_lab; ?></h2>

<h3>Daftar Barang di Lab</h3>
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
            <?php if (count($barang_lab) > 0): ?>
                <?php foreach ($barang_lab as $barang): ?>
                    <tr>
                        <td><?php echo $barang['nama']; ?></td>
                        <td><span class="status status-<?php echo $barang['kondisi']; ?>"><?php echo ucfirst($barang['kondisi']); ?></span></td>
                        <td><?php echo $barang['stok']; ?></td>
                        <td><?php echo $barang['keterangan']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Tidak ada barang di lab ini</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<h3>Riwayat Peminjaman</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($riwayat_peminjaman) > 0): ?>
                <?php foreach ($riwayat_peminjaman as $peminjaman): ?>
                    <tr>
                        <td><?php echo $peminjaman['nama_siswa']; ?></td>
                        <td><?php echo $peminjaman['nama_barang']; ?></td>
                        <td><?php echo $peminjaman['jumlah']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($peminjaman['tanggal_pinjam'])); ?></td>
                        <td><?php echo $peminjaman['tanggal_pengembalian'] ? date('d/m/Y', strtotime($peminjaman['tanggal_pengembalian'])) : '-'; ?></td>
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

<h3>Laporan Kerusakan</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Pelapor</th>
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
                        <td><?php echo $laporan['nama_pelapor']; ?></td>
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