<?php
session_start();
include("../koneksi.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// ===================== CRUD Galeri =====================

// Hapus Galeri
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = $conn->prepare("SELECT image_name FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if ($data && file_exists("../uploads/" . $data['image_name'])) {
        unlink("../uploads/" . $data['image_name']);
    }

    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php?msg=deleted");
    exit();
}

// Tambah Galeri
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['gambar'])) {
    $deskripsi = $_POST['deskripsi'];
    $fileName = time() . '_' . basename($_FILES['gambar']['name']);
    $targetDir = "../uploads/";
    $targetFile = $targetDir . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($imageFileType, $allowedTypes)) {
        move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile);
        $stmt = $conn->prepare("INSERT INTO gallery (image_name, deskripsi, upload_date) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $fileName, $deskripsi);
        $stmt->execute();
    }
    header("Location: dashboard.php?msg=added");
    exit();
}

// ===================== CRUD Pendaftar =====================

// Hapus Pendaftar
if (isset($_GET['hapus_pendaftar'])) {
    $id = intval($_GET['hapus_pendaftar']);
    $stmt = $conn->prepare("SELECT foto FROM pendaftar WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $foto = $stmt->get_result()->fetch_assoc();
    if ($foto && file_exists("../uploads/" . $foto['foto'])) {
        unlink("../uploads/" . $foto['foto']);
    }
    $stmt = $conn->prepare("DELETE FROM pendaftar WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php?msg=deleted_pendaftar");
    exit();
}

// Update Pendaftar
if (isset($_POST['update_pendaftar'])) {
    $id = intval($_POST['id']);
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $ayah = $_POST['ayah'];
    $ibu = $_POST['ibu'];
    $telepon = $_POST['telepon'];

    $stmt = $conn->prepare("UPDATE pendaftar SET nama=?, alamat=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?, ayah=?, ibu=?, telepon=? WHERE id=?");
    $stmt->bind_param("ssssssssi", $nama, $alamat, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $ayah, $ibu, $telepon, $id);
    $stmt->execute();
    header("Location: dashboard.php?msg=updated_pendaftar");
    exit();
}

// Ambil data galeri & pendaftar
$result = $conn->query("SELECT * FROM gallery ORDER BY upload_date DESC");
$pendaftar = $conn->query("SELECT * FROM pendaftar ORDER BY id DESC");

// Jika edit pendaftar
$edit_data = null;
if (isset($_GET['edit_pendaftar'])) {
    $id = intval($_GET['edit_pendaftar']);
    $stmt = $conn->prepare("SELECT * FROM pendaftar WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
}

// Proses update status
if (isset($_POST['id_pendaftar_status']) && isset($_POST['status'])) {
    $id = intval($_POST['id_pendaftar_status']);
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE pendaftar SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin PAUD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin PAUD</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="../review.php">Lihat Galeri</a></li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-white bg-danger px-3 rounded" href="logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container py-5">
        <h2 class="mb-4">Kelola Data Pendaftar</h2>

        <!-- Form Edit Data Pendaftar -->
        <?php if ($edit_data): ?>
            <form method="POST" class="mb-4">
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <input type="hidden" name="update_pendaftar" value="1">
                <div class="row mb-3">
                    <div class="col"><input type="text" name="nama" class="form-control" value="<?= $edit_data['nama'] ?>" required placeholder="Nama"></div>
                    <div class="col"><input type="text" name="alamat" class="form-control" value="<?= $edit_data['alamat'] ?>" required placeholder="Alamat"></div>
                </div>
                <div class="row mb-3">
                    <div class="col"><input type="text" name="tempat_lahir" class="form-control" value="<?= $edit_data['tempat_lahir'] ?>" required placeholder="Tempat Lahir"></div>
                    <div class="col"><input type="date" name="tanggal_lahir" class="form-control" value="<?= $edit_data['tanggal_lahir'] ?>" required></div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="Laki-laki" <?= $edit_data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $edit_data['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="col"><input type="text" name="ayah" class="form-control" value="<?= $edit_data['ayah'] ?>" required placeholder="Nama Ayah"></div>
                    <div class="col"><input type="text" name="ibu" class="form-control" value="<?= $edit_data['ibu'] ?>" required placeholder="Nama Ibu"></div>
                    <div class="col"><input type="text" name="telepon" class="form-control" value="<?= $edit_data['telepon'] ?>" required placeholder="Telepon"></div>
                </div>
                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
            </form>
        <?php endif; ?>

        <!-- Tabel Data Pendaftar -->
        <table class="table table-bordered">
            <thead class="table-info">
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Tempat, Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Orang Tua</th>
                    <th>Telepon</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $pendaftar->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td><?= htmlspecialchars($row['tempat_lahir']) . ', ' . htmlspecialchars($row['tanggal_lahir']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                        <td>Ayah: <?= htmlspecialchars($row['ayah']) ?><br>Ibu: <?= htmlspecialchars($row['ibu']) ?></td>
                        <td><?= htmlspecialchars($row['telepon']) ?></td>
                        <td>
                            <?php if (!empty($row['foto'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>" width="80">
                            <?php else: ?>
                                <em>Tidak ada</em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="dashboard.php?edit_pendaftar=<?= $row['id'] ?>" class="btn btn-sm btn-warning mb-1">Edit</a>
                            <a href="dashboard.php?hapus_pendaftar=<?= $row['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Yakin ingin hapus data ini?')">Hapus</a>

                            <!-- Dropdown Status -->
                            <form method="POST" action="dashboard.php" class="mt-2">
                                <input type="hidden" name="id_pendaftar_status" value="<?= $row['id'] ?>">
                                <select name="status" class="form-select form-select-sm text-white 
                        <?= $row['status'] == 'Diterima' ? 'bg-success' : ($row['status'] == 'Ditolak' ? 'bg-danger' : 'bg-secondary') ?>"
                                    onchange="this.form.submit()">
                                    <option value="Belum Diproses" <?= $row['status'] == 'Belum Diproses' ? 'selected' : '' ?>>Belum Diproses</option>
                                    <option value="Diterima" <?= $row['status'] == 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                                    <option value="Ditolak" <?= $row['status'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <hr class="my-5">
        <h2 class="mb-4">Kelola Galeri</h2>
        <!-- Upload Galeri -->
        <form method="POST" enctype="multipart/form-data" class="mb-4">
            <div class="mb-3">
                <label for="gambar" class="form-label">Upload Gambar</label>
                <input type="file" class="form-control" name="gambar" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Tambah</button>
        </form>

        <!-- Tabel Galeri -->
        <table class="table table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Gambar</th>
                    <th>Deskripsi</th>
                    <th>Upload Date</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><img src="../uploads/<?= htmlspecialchars($row['image_name']) ?>" width="100"></td>
                        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                        <td><?= $row['upload_date'] ?></td>
                        <td>
                            <a href="edit_galeri.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="dashboard.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>



        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>