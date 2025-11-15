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

// Proses tambah barang
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_barang'])) {
    $nama = $_POST['nama'];
    $keterangan = $_POST['keterangan'];
    $stok = $_POST['stok'];
    
    $stmt = $conn->prepare("INSERT INTO barang (nama, kategori, keterangan, kondisi, lokasi_id, lokasi_type, stok) VALUES (?, 'kelas', ?, 'baik', ?, 'kelas', ?)");
    $stmt->execute([$nama, $keterangan, $kelas_id, $stok]);
    
    echo '<div class="alert alert-success">Barang berhasil ditambahkan!</div>';
}

// Proses update barang
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_barang'])) {
    $barang_id = $_POST['barang_id'];
    $kondisi = $_POST['kondisi'];
    $keterangan = $_POST['keterangan'];
    $stok = $_POST['stok'];
    
    $stmt = $conn->prepare("UPDATE barang SET kondisi = ?, keterangan = ?, stok = ? WHERE id = ?");
    $stmt->execute([$kondisi, $keterangan, $stok, $barang_id]);
    
    echo '<div class="alert alert-success">Barang berhasil diperbarui!</div>';
}

// Get barang kelas
 $stmt = $conn->prepare("SELECT * FROM barang WHERE lokasi_id = ? AND lokasi_type = 'kelas'");
 $stmt->execute([$kelas_id]);
 $barang_kelas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Manajemen Barang Kelas <?php echo $nama_kelas; ?></h2>

<h3>Tambah Barang Baru</h3>
<form method="POST" action="">
    <input type="hidden" name="tambah_barang" value="1">
    <div class="form-group">
        <label for="nama">Nama Barang</label>
        <input type="text" id="nama" name="nama" required>
    </div>
    
    <div class="form-group">
        <label for="keterangan">Keterangan</label>
        <textarea name="keterangan" id="keterangan"></textarea>
    </div>
    
    <div class="form-group">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="1" value="1" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Tambah Barang</button>
</form>

<h3>Daftar Barang di Kelas</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kondisi</th>
                <th>Stok</th>
                <th>Keterangan</th>
                <th>Aksi</th>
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
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="editBarang(<?php echo $barang['id']; ?>, '<?php echo $barang['kondisi']; ?>', '<?php echo $barang['keterangan']; ?>', <?php echo $barang['stok']; ?>)">Edit</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Tidak ada barang di kelas ini</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Form Edit Barang (Hidden by default) -->
<form id="formEditBarang" method="POST" action="" style="display: none;">
    <input type="hidden" name="update_barang" value="1">
    <input type="hidden" name="barang_id" id="edit_barang_id">
    
    <h3>Edit Barang</h3>
    <div class="form-group">
        <label for="edit_kondisi">Kondisi</label>
        <select name="kondisi" id="edit_kondisi" required>
            <option value="baik">Baik</option>
            <option value="rusak_ringan">Rusak Ringan</option>
            <option value="rusak_berat">Rusak Berat</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="edit_keterangan">Keterangan</label>
        <textarea name="keterangan" id="edit_keterangan"></textarea>
    </div>
    
    <div class="form-group">
        <label for="edit_stok">Stok</label>
        <input type="number" id="edit_stok" name="stok" min="1" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <button type="button" class="btn btn-danger" onclick="batalEdit()">Batal</button>
</form>

<script>
function editBarang(id, kondisi, keterangan, stok) {
    document.getElementById('edit_barang_id').value = id;
    document.getElementById('edit_kondisi').value = kondisi;
    document.getElementById('edit_keterangan').value = keterangan;
    document.getElementById('edit_stok').value = stok;
    document.getElementById('formEditBarang').style.display = 'block';
}

function batalEdit() {
    document.getElementById('formEditBarang').style.display = 'none';
}
</script>