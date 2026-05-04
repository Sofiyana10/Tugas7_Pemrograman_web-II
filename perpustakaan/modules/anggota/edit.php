<?php
$page_title = "Edit Anggota";
require_once '../../config/database.php';
require_once '../../includes/header.php';

// cek apakah ada ID di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=ID tidak valid");
    exit();
}

$id = (int) $_GET['id'];
$errors = [];

// Ambil data buku untuk ditampilkan di form
if ($_SERVER['REQUEST_METHOD'] == 'GET') {

    $stmt = $conn->prepare("SELECT * FROM anggota WHERE id_anggota = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $stmt->close();
        closeConnection();
        header("Location: index.php?error=Buku tidak ditemukan");
        exit();
    }

    $data = $result->fetch_assoc();
    $stmt->close();

    // Set variabel untuk form
    $kode = $data['kode_anggota'];
    $nama = $data['nama'];
    $email = $data['email'];
    $telepon = $data['telepon'];
    $alamat = $data['alamat'];
    $tanggal_lahir = $data['tanggal_lahir'];
    $jenis_kelamin = $data['jenis_kelamin'];
    $pekerjaan = $data['pekerjaan'];
    $status = $data['status'];
    $foto_lama = $data['foto'];
}

// Proses update jika form di-submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $kode = sanitize($_POST['kode']);
    $nama = sanitize($_POST['nama']);
    $email = sanitize($_POST['email']);
    $telepon = sanitize($_POST['telepon']);
    $alamat = sanitize($_POST['alamat']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $pekerjaan = sanitize($_POST['pekerjaan']);
    $status = $_POST['status'];
    $foto_lama = $_POST['foto_lama'];

    // Validasi (sama seperti create)
    if (empty($kode)) {
        $errors[] = "Kode anggota wajib diisi";
    }

    if (empty($nama)) {
        $errors[] = "Nama wajib diisi";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid";
    }

    if (!preg_match('/^08[0-9]{8,11}$/', $telepon)) {
        $errors[] = "Telepon harus format 08xxxxxxxxxx";
    }

    // umur
    $umur = date('Y') - date('Y', strtotime($tanggal_lahir));
    if ($umur < 10) {
        $errors[] = "Minimal umur 10 tahun";
    }

    // cek email unik (kecuali dirinya sendiri)
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id_anggota FROM anggota WHERE email = ? AND id_anggota != ?");
        $stmt->bind_param("si", $email, $id);
        $stmt->execute();
        $cek = $stmt->get_result();

        if ($cek->num_rows > 0) {
            $errors[] = "Email sudah digunakan";
        }
        $stmt->close();
    }

    // UPLOAD FOTO 
    $foto = $foto_lama;

    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);

        // hapus foto lama
        if ($foto_lama && file_exists("uploads/" . $foto_lama)) {
            unlink("uploads/" . $foto_lama);
        }
    }

    // Jika tidak ada error, update database
    if (count($errors) == 0) {

        $stmt = $conn->prepare("UPDATE anggota SET 
            kode_anggota = ?, 
            nama = ?, 
            email = ?, 
            telepon = ?, 
            alamat = ?, 
            tanggal_lahir = ?, 
            jenis_kelamin = ?, 
            pekerjaan = ?, 
            status = ?, 
            foto = ?
            WHERE id_anggota = ?");

        $stmt->bind_param(
            "ssssssssssi",
            $kode,
            $nama,
            $email,
            $telepon,
            $alamat,
            $tanggal_lahir,
            $jenis_kelamin,
            $pekerjaan,
            $status,
            $foto,
            $id
        );

        if ($stmt->execute()) {
            $stmt->close();
            closeConnection();
            header("Location: index.php?success=Data berhasil diupdate");
            exit();
        } else {
            $errors[] = "Gagal update data";
        }

        $stmt->close();
    }
}
?>

<div class="container">
    <h2>Edit Anggota</h2>

    <!-- ERROR -->
    <?php if (count($errors) > 0): ?>
        <div style="color:red;">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="foto_lama" value="<?= $foto_lama ?>">

        <label>Kode Anggota</label><br>
        <input type="text" name="kode" value="<?= htmlspecialchars($kode) ?>"><br><br>

        <label>Nama</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br><br>

        <label>Email</label><br>
        <input type="text" name="email" value="<?= htmlspecialchars($email) ?>"><br><br>

        <label>Telepon</label><br>
        <input type="text" name="telepon" value="<?= $telepon ?>"><br><br>

        <label>Alamat</label><br>
        <textarea name="alamat"><?= htmlspecialchars($alamat) ?></textarea><br><br>

        <label>Tanggal Lahir</label><br>
        <input type="date" name="tanggal_lahir" value="<?= $tanggal_lahir ?>"><br><br>

        <label>Jenis Kelamin</label><br>
        <select name="jenis_kelamin">
            <option value="Laki-laki" <?= ($jenis_kelamin == 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
            <option value="Perempuan" <?= ($jenis_kelamin == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
        </select><br><br>

        <label>Pekerjaan</label><br>
        <input type="text" name="pekerjaan" value="<?= htmlspecialchars($pekerjaan) ?>"><br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="Aktif" <?= ($status == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
            <option value="Nonaktif" <?= ($status == 'Nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
        </select><br><br>

        <label>Foto</label><br>
        <?php if ($foto_lama): ?>
            <img src="uploads/<?= $foto_lama ?>" width="80"><br>
        <?php endif; ?>
        <input type="file" name="foto"><br><br>

        <button type="submit">Update</button>
        <a href="index.php">Batal</a>

    </form>
</div>

<?php
closeConnection();
require_once '../../includes/footer.php';
?>