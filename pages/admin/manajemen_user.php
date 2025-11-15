<?php
require_once 'config/database.php';

// Proses tambah user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_user'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $kelas_id = $_POST['kelas_id'] ?? null;
    $lab_id = $_POST['lab_id'] ?? null;
    
    try {
        $stmt = $conn->prepare("INSERT INTO users (username, password, nama, role, kelas_id, lab_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$username, $password, $nama, $role, $kelas_id, $lab_id]);
        
        // Jika role wali kelas, update kelas dengan wali_kelas_id
        if ($role == 'wali_kelas' && $kelas_id) {
            $stmt = $conn->prepare("UPDATE kelas SET wali_kelas_id = LAST_INSERT_ID() WHERE id = ?");
            $stmt->execute([$kelas_id]);
        }
        
        // Jika role penjaga lab, update laboratorium dengan penjaga_lab_id
        if ($role == 'laboran' && $lab_id) {
            $stmt = $conn->prepare("UPDATE laboratorium SET penjaga_lab_id = LAST_INSERT_ID() WHERE id = ?");
            $stmt->execute([$lab_id]);
        }
        
        echo '<div class="alert alert-success">User berhasil ditambahkan!</div>';
    } catch(PDOException $e) {
        echo '<div class="alert alert-danger">Username sudah digunakan!</div>';
    }
}

// Get data kelas
 $kelas = $conn->query("SELECT * FROM kelas ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);

// Get data lab
 $lab = $conn->query("SELECT * FROM laboratorium ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);

// Get semua user
 $stmt = $conn->query("SELECT u.*, k.nama as nama_kelas, l.nama as nama_lab FROM users u LEFT JOIN kelas k ON u.kelas_id = k.id LEFT JOIN laboratorium l ON u.lab_id = l.id ORDER BY u.role, u.nama");
 $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Manajemen User</h2>

<h3>Tambah User Baru</h3>
<form method="POST" action="">
    <input type="hidden" name="tambah_user" value="1">
    <div class="form-group">
        <label for="nama">Nama</label>
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" id="nama" name="nama" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="username">Username</label>
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" id="username" name="username" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="password">Password</label>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="role">Role</label>
        <div class="input-group">
            <i class="fas fa-user-tag"></i>
            <select name="role" id="role" required onchange="showConditionalField()">
                <option value="">Pilih Role</option>
                <option value="siswa">Siswa</option>
                <option value="wali_kelas">Wali Kelas</option>
                <option value="laboran">Penjaga Lab</option>
                <option value="admin">Admin</option>
            </select>
        </div>
    </div>
    
    <!-- Field untuk Siswa -->
    <div id="siswa-field" class="conditional-field" style="display: none;">
        <div class="form-group">
            <label for="kelas_id">Kelas</label>
            <div class="input-group">
                <i class="fas fa-school"></i>
                <select name="kelas_id" id="kelas_id">
                    <option value="">Pilih Kelas</option>
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?php echo $k['id']; ?>"><?php echo $k['nama']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Field untuk Wali Kelas -->
    <div id="wali_kelas-field" class="conditional-field" style="display: none;">
        <div class="form-group">
            <label for="wali_kelas_id">Wali Kelas Pengampu</label>
            <div class="input-group">
                <i class="fas fa-chalkboard-teacher"></i>
                <select name="kelas_id" id="wali_kelas_id">
                    <option value="">Pilih Kelas</option>
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?php echo $k['id']; ?>"><?php echo $k['nama']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Field untuk Penjaga Lab -->
    <div id="laboran-field" class="conditional-field" style="display: none;">
        <div class="form-group">
            <label for="lab_id">Laboratorium</label>
            <div class="input-group">
                <i class="fas fa-flask"></i>
                <select name="lab_id" id="lab_id">
                    <option value="">Pilih Lab</option>
                    <?php foreach ($lab as $l): ?>
                        <option value="<?php echo $l['id']; ?>"><?php echo $l['nama']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary">Tambah User</button>
</form>

<h3>Daftar User</h3>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Nama</th>
                <th>Role</th>
                <th>Kelas/Lab</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) > 0): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['nama']; ?></td>
                        <td><?php echo ucfirst($user['role']); ?></td>
                        <td><?php echo ($user['nama_kelas'] ?? $user['nama_lab'] ?? '-'); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="proses_hapus_user.php?id=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Tidak ada data user</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function showConditionalField() {
    const role = document.getElementById('role').value;
    
    // Hide all conditional fields
    document.getElementById('siswa-field').style.display = 'none';
    document.getElementById('wali_kelas-field').style.display = 'none';
    document.getElementById('laboran-field').style.display = 'none';
    
    // Show relevant field based on role
    if (role === 'siswa') {
        document.getElementById('siswa-field').style.display = 'block';
    } else if (role === 'wali_kelas') {
        document.getElementById('wali_kelas-field').style.display = 'block';
    } else if (role === 'laboran') {
        document.getElementById('laboran-field').style.display = 'block';
    }
}

function confirmDelete() {
    return confirm('Apakah Anda yakin ingin menghapus user ini?');
}
</script>