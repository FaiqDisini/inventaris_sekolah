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

// Proses approval peminjaman
if (isset($_GET['action']) && isset($_GET['id'])) {
    $peminjaman_id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'approve') {
        $stmt = $conn->prepare("UPDATE peminjaman SET status = 'disetujui' WHERE id = ?");
        $stmt->execute([$peminjaman_id]);
        echo '<div class="alert alert-success">Peminjaman disetujui!</div>';
    } elseif ($action == 'reject') {
        $stmt = $conn->prepare("UPDATE peminjaman SET status = 'ditolak' WHERE id = ?");
        $stmt->execute([$peminjaman_id]);
        echo '<div class="alert alert-danger">Peminjaman ditolak!</div>';
    } elseif ($action == 'pinjam') {
        $stmt = $conn->prepare("UPDATE peminjaman SET status = 'dipinjam' WHERE id = ?");
        $stmt->execute([$peminjaman_id]);
        echo '<div class="alert alert-success">Barang dipinjamkan!</div>';
    } elseif ($action == 'kembali') {
        $stmt = $conn->prepare("UPDATE peminjaman SET status = 'dikembalikan', tanggal_pengembalian = CURDATE() WHERE id = ?");
        $stmt->execute([$peminjaman_id]);
        echo '<div class="alert alert-success">Barang telah dikembalikan!</div>';
    }
}

// Get permintaan peminjaman pending
 $stmt = $conn->prepare("SELECT p.*, b.nama as nama_barang, u.nama as nama_siswa FROM peminjaman p JOIN barang b ON p.barang_id = b.id JOIN users u ON p.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' AND p.status = 'pending' ORDER BY p.created_at DESC");
 $stmt->execute([$lab_id]);
 $permintaan_pending = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get peminjaman disetujui
 $stmt = $conn->prepare("SELECT p.*, b.nama as nama_barang, u.nama as nama_siswa FROM peminjaman p JOIN barang b ON p.barang_id = b.id JOIN users u ON p.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' AND p.status = 'disetujui' ORDER BY p.created_at DESC");
 $stmt->execute([$lab_id]);
 $peminjaman_disetujui = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get peminjaman aktif
 $stmt = $conn->prepare("SELECT p.*, b.nama as nama_barang, u.nama as nama_siswa FROM peminjaman p JOIN barang b ON p.barang_id = b.id JOIN users u ON p.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' AND p.status = 'dipinjam' ORDER BY p.created_at DESC");
 $stmt->execute([$lab_id]);
 $peminjaman_aktif = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get riwayat peminjaman
 $stmt = $conn->prepare("SELECT p.*, b.nama as nama_barang, u.nama as nama_siswa FROM peminjaman p JOIN barang b ON p.barang_id = b.id JOIN users u ON p.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' ORDER BY p.created_at DESC LIMIT 10");
 $stmt->execute([$lab_id]);
 $riwayat_peminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Manajemen Peminjaman Lab - <?php echo $nama_lab; ?></h2>

<h3>Permintaan Peminjaman Pending</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Keperluan</th>
                <th>Tanggal Pinjam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($permintaan_pending) > 0): ?>
                <?php foreach ($permintaan_pending as $peminjaman): ?>
                    <tr>
                        <td><?php echo $peminjaman['nama_siswa']; ?></td>
                        <td><?php echo $peminjaman['nama_barang']; ?></td>
                        <td><?php echo $peminjaman['jumlah']; ?></td>
                        <td><?php echo $peminjaman['keperluan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($peminjaman['tanggal_pinjam'])); ?></td>
                        <td>
                            <a href="index.php?page=peminjaman_lab&action=approve&id=<?php echo $peminjaman['id']; ?>" class="btn btn-success btn-sm">Setujui</a>
                            <a href="index.php?page=peminjaman_lab&action=reject&id=<?php echo $peminjaman['id']; ?>" class="btn btn-danger btn-sm">Tolak</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Tidak ada permintaan peminjaman pending</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<h3>Peminjaman Disetujui</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Keperluan</th>
                <th>Tanggal Pinjam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($peminjaman_disetujui) > 0): ?>
                <?php foreach ($peminjaman_disetujui as $peminjaman): ?>
                    <tr>
                        <td><?php echo $peminjaman['nama_siswa']; ?></td>
                        <td><?php echo $peminjaman['nama_barang']; ?></td>
                        <td><?php echo $peminjaman['jumlah']; ?></td>
                        <td><?php echo $peminjaman['keperluan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($peminjaman['tanggal_pinjam'])); ?></td>
                        <td>
                            <a href="index.php?page=peminjaman_lab&action=pinjam&id=<?php echo $peminjaman['id']; ?>" class="btn btn-primary btn-sm">Pinjamkan</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Tidak ada peminjaman disetujui</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<h3>Peminjaman Aktif</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($peminjaman_aktif) > 0): ?>
                <?php foreach ($peminjaman_aktif as $peminjaman): ?>
                    <tr>
                        <td><?php echo $peminjaman['nama_siswa']; ?></td>
                        <td><?php echo $peminjaman['nama_barang']; ?></td>
                        <td><?php echo $peminjaman['jumlah']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($peminjaman['tanggal_pinjam'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($peminjaman['tanggal_kembali'])); ?></td>
                        <td>
                            <a href="index.php?page=peminjaman_lab&action=kembali&id=<?php echo $peminjaman['id']; ?>" class="btn btn-success btn-sm">Dikembalikan</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Tidak ada peminjaman aktif</td>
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