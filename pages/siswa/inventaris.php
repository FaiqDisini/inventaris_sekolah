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

// Get barang lab
 $stmt = $conn->prepare("SELECT b.*, l.nama as nama_lab FROM barang b JOIN laboratorium l ON b.lokasi_id = l.id WHERE b.lokasi_type = 'lab'");
 $stmt->execute();
 $barang_lab = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Daftar Inventaris - Kelas <?php echo $nama_kelas; ?></h2>

<h3>Barang di Kelas Anda</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kategori</th>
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
                        <td><?php echo ucfirst($barang['kategori']); ?></td>
                        <td><span class="status status-<?php echo $barang['kondisi']; ?>"><?php echo ucfirst($barang['kondisi']); ?></span></td>
                        <td><?php echo $barang['stok']; ?></td>
                        <td><?php echo $barang['keterangan']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Tidak ada barang di kelas Anda</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<h3>Barang Laboratorium</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Laboratorium</th>
                <th>Kondisi</th>
                <th>Stok Tersedia</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($barang_lab) > 0): ?>
                <?php foreach ($barang_lab as $barang): ?>
                    <tr>
                        <td><?php echo $barang['nama']; ?></td>
                        <td><?php echo $barang['nama_lab']; ?></td>
                        <td><span class="status status-<?php echo $barang['kondisi']; ?>"><?php echo ucfirst($barang['kondisi']); ?></span></td>
                        <td><?php echo $barang['stok']; ?></td>
                        <td><?php echo $barang['keterangan']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Tidak ada barang laboratorium</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>