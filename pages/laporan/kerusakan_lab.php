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

// Proses tambah laporan kerusakan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_laporan'])) {
    $barang_id = $_POST['barang_id'];
    $keterangan = $_POST['keterangan'];
    
    $stmt = $conn->prepare("INSERT INTO laporan_kerusakan (user_id, barang_id, keterangan, status) VALUES (?, ?, ?, 'pending')");
    $stmt->execute([$user_id, $barang_id, $keterangan]);
    
    echo '<div class="alert alert-success">Laporan kerusakan berhasil ditambahkan!</div>';
}

// Proses verifikasi laporan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['verifikasi_laporan'])) {
    $laporan_id = $_POST['laporan_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE laporan_kerusakan SET status = ? WHERE id = ?");
    $stmt->execute([$status, $laporan_id]);
    
    echo '<div class="alert alert-success">Laporan berhasil diperbarui!</div>';
}

// Get barang lab
 $stmt = $conn->prepare("SELECT * FROM barang WHERE lokasi_id = ? AND lokasi_type = 'lab'");
 $stmt->execute([$lab_id]);
 $barang_lab = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get laporan kerusakan pending
 $stmt = $conn->prepare("SELECT lk.*, b.nama as nama_barang, u.nama as nama_pelapor FROM laporan_kerusakan lk JOIN barang b ON lk.barang_id = b.id JOIN users u ON lk.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' AND lk.status = 'pending'");
 $stmt->execute([$lab_id]);
 $laporan_pending = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get semua laporan kerusakan
 $stmt = $conn->prepare("SELECT lk.*, b.nama as nama_barang, u.nama as nama_pelapor FROM laporan_kerusakan lk JOIN barang b ON lk.barang_id = b.id JOIN users u ON lk.user_id = u.id WHERE b.lokasi_id = ? AND b.lokasi_type = 'lab' ORDER BY lk.created_at DESC");
 $stmt->execute([$lab_id]);
 $semua_laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Manajemen Kerusakan Lab - <?php echo $nama_lab; ?></h2>

<h3>Tambah Laporan Kerusakan</h3>
<form method="POST" action="">
    <input type="hidden" name="tambah_laporan" value="1">
    <div class="form-group">
        <label for="barang_id">Pilih Barang yang Rusak</label>
        <select name="barang_id" id="barang_id" required>
            <option value="">Pilih Barang</option>
            <?php foreach ($barang_lab as $barang): ?>
                <option value="<?php echo $barang['id']; ?>"><?php echo $barang['nama']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="keterangan">Keterangan Kerusakan</label>
        <textarea name="keterangan" id="keterangan" required></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Tambah Laporan</button>
</form>

<h3>Laporan Kerusakan Pending</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Pelapor</th>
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
                        <td><?php echo $laporan['nama_pelapor']; ?></td>
                        <td><?php echo $laporan['nama_barang']; ?></td>
                        <td><?php echo $laporan['keterangan']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($laporan['created_at'])); ?></td>
                        <td>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="verifikasi_laporan" value="1">
                                <input type="hidden" name="laporan_id" value="<?php echo $laporan['id']; ?>">
                                <input type="hidden" name="status" value="diverifikasi">
                                <button type="submit" class="btn btn-success btn-sm">Valid</button>
                            </form>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="verifikasi_laporan" value="1">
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
                <th>Pelapor</th>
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