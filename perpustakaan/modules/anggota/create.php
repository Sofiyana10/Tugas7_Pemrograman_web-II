<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $kode = sanitize($_POST['kode']);
    $nama = sanitize($_POST['nama']);
    $email = sanitize($_POST['email']);
    $telepon = sanitize($_POST['telepon']);
    $tanggal_lahir = $_POST['tanggal_lahir'];

    // validasi
    if (empty($kode)) {
        $errors[] = "Kode wajib diisi";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid";
    }

    if (!preg_match('/^08[0-9]{8,11}$/', $telepon)) {
        $errors[] = "Telepon harus format 08xxxxxxxxxx";
    }

    $umur = date('Y') - date('Y', strtotime($tanggal_lahir));
    if ($umur < 10) {
        $errors[] = "Umur minimal 10 tahun";
    }

    // upload foto
    $foto = "";
    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
    }

    // insert
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO anggota 
        (kode_anggota,nama,email,telepon,alamat,tanggal_lahir,jenis_kelamin,pekerjaan,tanggal_daftar,status,foto)
        VALUES (?,?,?,?,?,?,?,?,CURDATE(),'Aktif',?)");

        $stmt->bind_param(
            "sssssssss",
            $kode,
            $nama,
            $email,
            $telepon,
            $_POST['alamat'],
            $tanggal_lahir,
            $_POST['jk'],
            $_POST['pekerjaan'],
            $foto
        );

        if ($stmt->execute()) {
            header("Location: index.php?success=Berhasil tambah data");
            exit();
        } else {
            $errors[] = "Gagal simpan";
        }
    }
}
?>

<div class="container mt-4">
    <div class="card p-4">

        <h3 class="mb-3">Tambah Anggota</h3>

        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= $e ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="row">
                <div class="col-md-6 mb-2">
                    <label>Kode</label>
                    <input type="text" name="kode" class="form-control" required>
                </div>

                <div class="col-md-6 mb-2">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-2">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control" required>
                </div>

                <div class="col-md-6 mb-2">
                    <label>Telepon</label>
                    <input type="text" name="telepon" class="form-control" required>
                </div>
            </div>

            <div class="mb-2">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control"></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-2">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required>
                </div>

                <div class="col-md-6 mb-2">
                    <label>Jenis Kelamin</label>
                    <select name="jk" class="form-select">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="mb-2">
                <label>Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control">
            </div>

            <div class="mb-3">
                <label>Foto</label>
                <input type="file" name="foto" class="form-control">
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>