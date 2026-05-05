<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Edit Kategori - UTS</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body>

        <?php
        require_once 'config/database.php';

        $errors = [];
        $id = 0;
        $kode = '';
        $nama = '';
        $deskripsi = '';
        $status = 'Aktif';

        // TODO : ambil ID dari GET
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
        } else {
            header("Location: index.php?error=ID tidak ditemukan");
            exit;
        }

        // TODO : retrieve data berdasarkan ID
        $stmt = $conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            header("Location: index.php?error=Data tidak ditemukan");
            exit;
        }

        $data = $result->fetch_assoc();

        // set default value ke form
        $kode = $data['kode_kategori'];
        $nama = $data['nama_kategori'];
        $deskripsi = $data['deskripsi'];
        $status = $data['status'];

        // TODO : jika POST, proses update
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // ambil data
            $kode = trim($_POST['kode_kategori']);
            $nama = trim($_POST['nama_kategori']);
            $deskripsi = trim($_POST['deskripsi']);
            $status = $_POST['status'];

            // ===== VALIDASI =====

            // kode
            if (empty($kode)) {
                $errors[] = "Kode kategori wajib diisi";
            } elseif (strlen($kode) < 4 || strlen($kode) > 10) {
                $errors[] = "Kode kategori harus 4-10 karakter";
            } elseif (!preg_match('/^KAT-\d+$/', $kode)) {
                $errors[] = "Format kode harus KAT- diikuti angka";
            }

            // nama
            if (empty($nama)) {
                $errors[] = "Nama kategori wajib diisi";
            } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
                $errors[] = "Nama kategori harus 3-50 karakter";
            }

            // deskripsi
            if (!empty($deskripsi) && strlen($deskripsi) > 200) {
                $errors[] = "Deskripsi maksimal 200 karakter";
            }

            // status
            if ($status !== 'Aktif' && $status !== 'Nonaktif') {
                $errors[] = "Status tidak valid";
            }

            // TODO : cek duplikasi (exclude data sendiri)
            if (empty($errors)) {
                $cek = $conn->prepare("SELECT id_kategori FROM kategori WHERE kode_kategori = ? AND id_kategori != ?");
                $cek->bind_param("si", $kode, $id);
                $cek->execute();
                $cek->store_result();

                if ($cek->num_rows > 0) {
                    $errors[] = "Kode kategori sudah digunakan";
                }
            }

            // TODO : proses update
            if (empty($errors)) {
                $sql = "UPDATE kategori SET kode_kategori=?, nama_kategori=?, deskripsi=?, status=? WHERE id_kategori=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssi", $kode, $nama, $deskripsi, $status, $id);

                if ($stmt->execute()) {
                    header("Location: index.php?success=Data berhasil diupdate");
                    exit;
                } else {
                    $errors[] = "Gagal update data";
                }
            }
        }
        ?>

        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">

                    <div class="card">
                        <div class="card-header">
                            <h4>Edit Kategori</h4>
                        </div>

                        <div class="card-body">

                            <!-- tampilkan error -->
                            <?php if (!empty($errors)) : ?>
                                <div class="alert alert-danger">
                                    <ul>
                                        <?php foreach ($errors as $e) : ?>
                                            <li><?= $e ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form method="POST">

                                <!-- kode -->
                                <div class="mb-3">
                                    <label>Kode Kategori</label>
                                    <input type="text" name="kode_kategori" class="form-control" value="<?= htmlspecialchars($kode) ?>" required>
                                </div>

                                <!-- nama -->
                                <div class="mb-3">
                                    <label>Nama Kategori</label>
                                    <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($nama) ?>" required>
                                </div>

                                <!-- deskripsi -->
                                <div class="mb-3">
                                    <label>Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control"><?= htmlspecialchars($deskripsi) ?></textarea>
                                </div>

                                <!-- status -->
                                <div class="mb-3">
                                    <label>Status</label><br>
                                    <input type="radio" name="status" value="Aktif" <?= $status == 'Aktif' ? 'checked' : '' ?>> Aktif
                                    <input type="radio" name="status" value="Nonaktif" <?= $status == 'Nonaktif' ? 'checked' : '' ?>> Nonaktif
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </body>
</html>