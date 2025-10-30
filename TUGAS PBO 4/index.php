<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
/**
 * File: index.php
 * Peran: Controller dan View (Front-End Logic & UI)
 * Konsep PBO: Penggunaan Objek, Penerapan MVC sederhana.
 */
require_once 'Siswa.php';
require_once 'SiswaManager.php';

// Inisialisasi Service Manager (Hanya perlu satu objek ini)
$manager = new SiswaManager();
$message = '';
$editing_siswa = null; 

// --- CONTROLLER LOGIC: Menangani POST Request (Tambah & Update) ---

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Logika CREATE
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $nisn = htmlspecialchars(trim($_POST['nisn']));
        $nama = htmlspecialchars(trim($_POST['nama']));
        $kelas = htmlspecialchars(trim($_POST['kelas']));

        // PBO: Membuat objek Siswa baru sebelum menambahkannya ke Manager
        $newSiswa = new Siswa($nisn, $nama, $kelas); 
        if ($manager->addSiswa($newSiswa)) {
            $message = '✅ Data siswa berhasil ditambahkan!';
        } else {
            $message = '❌ Gagal: NISN sudah terdaftar!';
        }
    }
    // Logika UPDATE
    elseif (isset($_POST['action']) && $_POST['action'] == 'update') {
        $nisn = htmlspecialchars(trim($_POST['nisn_edit']));
        $nama = htmlspecialchars(trim($_POST['nama_edit']));
        $kelas = htmlspecialchars(trim($_POST['kelas_edit']));

        if ($manager->updateSiswa($nisn, $nama, $kelas)) {
            $message = '✅ Data siswa dengan NISN ' . $nisn . ' berhasil diperbarui!';
        } else {
            $message = '❌ Gagal memperbarui data.';
        }
    }
    // Redirect setelah POST
    header('Location: ' . $_SERVER['PHP_SELF'] . '?msg=' . urlencode($message));
    exit();
}

// --- CONTROLLER LOGIC: Menangani GET Request (Hapus & Edit) ---

// Logika GET untuk DELETE
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['nisn'])) {
    if ($manager->deleteSiswa($_GET['nisn'])) {
        $message = '✅ Data siswa dengan NISN ' . $_GET['nisn'] . ' berhasil dihapus!';
    } else {
        $message = '❌ Gagal menghapus data.';
    }
    header('Location: ' . $_SERVER['PHP_SELF'] . '?msg=' . urlencode($message));
    exit();
}

// Logika GET untuk EDIT (Mengambil data siswa yang akan di edit)
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['nisn'])) {
    // PBO: Menggunakan metode findByNisn dari Manager untuk mendapatkan objek Siswa
    $editing_siswa = $manager->findByNisn($_GET['nisn']);
    if (!$editing_siswa) {
        $message = '❌ Data siswa tidak ditemukan.';
    }
}

// Menampilkan pesan dari redirect
if (isset($_GET['msg'])) {
    $message = urldecode($_GET['msg']);
}

// Ambil semua data siswa (Objek Siswa) untuk ditampilkan (READ)
$daftar_siswa = $manager->getAllSiswa();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Manajemen Data Siswa (PBO)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        form { margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 4px; background-color: #f9f9f9; }
        input[type="text"] { width: 100%; padding: 8px; margin-bottom: 10px; box-sizing: border-box; }
        button { background-color: #5cb85c; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .action-link { margin-right: 5px; text-decoration: none; padding: 5px 10px; border-radius: 3px; }
        .edit { background-color: #f0ad4e; color: white; }
        .delete { background-color: #d9534f; color: white; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #dff0d8; color: #3c763d; border: 1px solid #d6e9c6; }
        .edit-form { background-color: #fff8e1; border-color: #ffe0b2; }
    </style>
</head>
<body>

<div class="container">
    <h1>👨‍🎓 Manajemen Data Siswa (PBO)</h1>
    
    <?php if ($message): ?>
        <p class="message"><?= $message ?></p>
    <?php endif; ?>
    
    <h2>Tambah Siswa Baru</h2>
    <form method="POST" action="">
        <input type="hidden" name="action" value="add">
        <label for="nisn">NISN:</label>
        <input type="text" id="nisn" name="nisn" required placeholder="Contoh: 003">
        
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required placeholder="Nama Siswa">
        
        <label for="kelas">Kelas:</label>
        <input type="text" id="kelas" name="kelas" required placeholder="Contoh: X RPL C">
        
        <button type="submit">Tambah Data</button>
    </form>

    <?php if ($editing_siswa): ?>
    <h2 style="color: #f0ad4e;">Edit Data Siswa: <?= $editing_siswa->getNama() ?></h2>
    <form method="POST" action="" class="edit-form">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="nisn_edit" value="<?= $editing_siswa->getNisn() ?>">
        
        <label for="nisn_edit">NISN (Tidak dapat diubah):</label>
        <input type="text" value="<?= $editing_siswa->getNisn() ?>" disabled>

        <label for="nama_edit">Nama:</label>
        <input type="text" id="nama_edit" name="nama_edit" value="<?= $editing_siswa->getNama() ?>" required>
        
        <label for="kelas_edit">Kelas:</label>
        <input type="text" id="kelas_edit" name="kelas_edit" value="<?= $editing_siswa->getKelas() ?>" required>
        
        <button type="submit" style="background-color: #f0ad4e;">Simpan Perubahan</button>
        <a href="index.php" class="action-link" style="background-color: #6c757d; color: white;">Batal</a>
    </form>
    <?php endif; ?>
    
    <h2>Daftar Siswa</h2>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftar_siswa)): ?>
                <tr><td colspan="5" style="text-align: center;">Belum ada data siswa.</td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($daftar_siswa as $siswa): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($siswa->getNisn()) ?></td>
                    <td><?= htmlspecialchars($siswa->getNama()) ?></td>
                    <td><?= htmlspecialchars($siswa->getKelas()) ?></td>
                    <td>
                        <a href="?action=edit&nisn=<?= $siswa->getNisn() ?>" class="action-link edit">Edit</a>
                        <a href="?action=delete&nisn=<?= $siswa->getNisn() ?>" class="action-link delete" onclick="return confirm('Yakin ingin menghapus <?= $siswa->getNama() ?>?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
</div>

</body>
</html>
</body>
</html>