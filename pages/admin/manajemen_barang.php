<?php
require_once 'config/database.php';

// Proses tambah barang
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_barang'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $keterangan = $_POST['keterangan'];
    $kondisi = $_POST['kondisi'];
    $lokasi_type = $_POST['lokasi_type'];
    $lokasi_id = $_POST['lokasi_id'];
    $stok = $_POST['stok'];
    
    $stmt = $conn->prepare("INSERT INTO barang (nama, kategori, keterangan, kondisi, lokasi_id, lokasi_type, stok) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nama, $kategori, $keterangan, $kondisi, $lokasi_id, $lokasi_type, $stok]);
    
    echo '<div class="alert alert-success">Barang berhasil ditambahkan!</div>';
}

// Proses update barang
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_barang'])) {
    $barang_id = $_POST['barang_id'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $keterangan = $_POST['keterangan'];
    $kondisi = $_POST['kondisi'];
    $lokasi_type = $_POST['lokasi_type'];
    $lokasi_id = $_POST['lokasi_id'];
    $stok = $_POST['stok'];
    
    $stmt = $conn->prepare("UPDATE barang SET nama = ?, kategori = ?, keterangan = ?, kondisi = ?, lokasi_id = ?, lokasi_type = ?, stok = ? WHERE id = ?");
    $stmt->execute([$nama, $kategori, $keterangan, $kondisi, $lokasi_id, $lokasi_type, $stok, $barang_id]);
    
    echo '<div class="alert alert-success">Barang berhasil diperbarui!</div>';
}

// Get data kelas
 $kelas = $conn->query("SELECT * FROM kelas ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);

// Get data lab
 $lab = $conn->query("SELECT * FROM laboratorium ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);

// Get semua barang
 $stmt = $conn->query("SELECT b.*, 
    CASE 
        WHEN b.lokasi_type = 'kelas' THEN (SELECT nama FROM kelas WHERE id = b.lokasi_id)
        WHEN b.lokasi_type = 'lab' THEN (SELECT nama FROM laboratorium WHERE id = b.lokasi_id)
    END as nama_lokasi
    FROM barang b ORDER BY b.kategori, b.nama");
 $barang = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Manajemen Inventaris Sekolah</h2>

<h3>Tambah Barang Baru</h3>
<form method="POST" action="">
    <input type="hidden" name="tambah_barang" value="1">
    <div class="form-group">
        <label for="nama">Nama Barang</label>
        <input type="text" id="nama" name="nama" required>
    </div>
    
    <div class="form-group">
        <label for="kategori">Kategori</label>
        <select name="kategori" id="kategori" required>
            <option value="kelas">Kelas</option>
            <option value="lab">Laboratorium</option>
            <option value="umum">Umum</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="keterangan">Keterangan</label>
        <textarea name="keterangan" id="keterangan"></textarea>
    </div>
    
    <div class="form-group">
        <label for="kondisi">Kondisi</label>
        <select name="kondisi" id="kondisi" required>
            <option value="baik">Baik</option>
            <option value="rusak_ringan">Rusak Ringan</option>
            <option value="rusak_berat">Rusak Berat</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="lokasi_type">Lokasi</label>
        <select name="lokasi_type" id="lokasi_type" required onchange="updateLokasiOptions()">
            <option value="">Pilih Lokasi</option>
            <option value="kelas">Kelas</option>
            <option value="lab">Laboratorium</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="lokasi_id">Detail Lokasi</label>
        <select name="lokasi_id" id="lokasi_id" required>
            <option value="">Pilih Detail Lokasi</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="1" value="1" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Tambah Barang</button>
</form>

<h3>Daftar Barang</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th>Stok</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($barang) > 0): ?>
                <?php foreach ($barang as $item): ?>
                    <tr>
                        <td><?php echo $item['nama']; ?></td>
                        <td><?php echo ucfirst($item['kategori']); ?></td>
                        <td><?php echo $item['nama_lokasi']; ?></td>
                        <td><span class="status status-<?php echo $item['kondisi']; ?>"><?php echo ucfirst($item['kondisi']); ?></span></td>
                        <td><?php echo $item['stok']; ?></td>
                        <td><?php echo $item['keterangan']; ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="editBarang(<?php echo $item['id']; ?>, '<?php echo $item['nama']; ?>', '<?php echo $item['kategori']; ?>', '<?php echo $item['keterangan']; ?>', '<?php echo $item['kondisi']; ?>', '<?php echo $item['lokasi_type']; ?>', <?php echo $item['lokasi_id']; ?>, <?php echo $item['stok']; ?>)">Edit</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Tidak ada data barang</td>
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
        <label for="edit_nama">Nama Barang</label>
        <input type="text" id="edit_nama" name="nama" required>
    </div>
    
    <div class="form-group">
        <label for="edit_kategori">Kategori</label>
        <select name="kategori" id="edit_kategori" required>
            <option value="kelas">Kelas</option>
            <option value="lab">Laboratorium</option>
            <option value="umum">Umum</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="edit_keterangan">Keterangan</label>
        <textarea name="keterangan" id="edit_keterangan"></textarea>
    </div>
    
    <div class="form-group">
        <label for="edit_kondisi">Kondisi</label>
        <select name="kondisi" id="edit_kondisi" required>
            <option value="baik">Baik</option>
            <option value="rusak_ringan">Rusak Ringan</option>
            <option value="rusak_berat">Rusak Berat</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="edit_lokasi_type">Lokasi</label>
        <select name="lokasi_type" id="edit_lokasi_type" required onchange="updateEditLokasiOptions()">
            <option value="kelas">Kelas</option>
            <option value="lab">Laboratorium</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="edit_lokasi_id">Detail Lokasi</label>
        <select name="lokasi_id" id="edit_lokasi_id" required>
        </select>
    </div>
    
    <div class="form-group">
        <label for="edit_stok">Stok</label>
        <input type="number" id="edit_stok" name="stok" min="1" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <button type="button" class="btn btn-danger" onclick="batalEdit()">Batal</button>
</form>

<script>
// Data untuk dropdown lokasi
const kelasData = <?php echo json_encode($kelas); ?>;
const labData = <?php echo json_encode($lab); ?>;

function updateLokasiOptions() {
    const lokasiType = document.getElementById('lokasi_type').value;
    const lokasiSelect = document.getElementById('lokasi_id');
    
    // Clear options
    lokasiSelect.innerHTML = '<option value="">Pilih Detail Lokasi</option>';
    
    if (lokasiType === 'kelas') {
        kelasData.forEach(kelas => {
            lokasiSelect.innerHTML += `<option value="${kelas.id}">${kelas.nama}</option>`;
        });
    } else if (lokasiType === 'lab') {
        labData.forEach(lab => {
            lokasiSelect.innerHTML += `<option value="${lab.id}">${lab.nama}</option>`;
        });
    }
}

function updateEditLokasiOptions() {
    const lokasiType = document.getElementById('edit_lokasi_type').value;
    const lokasiSelect = document.getElementById('edit_lokasi_id');
    
    // Clear options
    lokasiSelect.innerHTML = '';
    
    if (lokasiType === 'kelas') {
        kelasData.forEach(kelas => {
            lokasiSelect.innerHTML += `<option value="${kelas.id}">${kelas.nama}</option>`;
        });
    } else if (lokasiType === 'lab') {
        labData.forEach(lab => {
            lokasiSelect.innerHTML += `<option value="${lab.id}">${lab.nama}</option>`;
        });
    }
}

function editBarang(id, nama, kategori, keterangan, kondisi, lokasi_type, lokasi_id, stok) {
    document.getElementById('edit_barang_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_kategori').value = kategori;
    document.getElementById('edit_keterangan').value = keterangan;
    document.getElementById('edit_kondisi').value = kondisi;
    document.getElementById('edit_lokasi_type').value = lokasi_type;
    document.getElementById('edit_stok').value = stok;
    
    updateEditLokasiOptions();
    document.getElementById('edit_lokasi_id').value = lokasi_id;
    
    document.getElementById('formEditBarang').style.display = 'block';
}

function batalEdit() {
    document.getElementById('formEditBarang').style.display = 'none';
}
</script>