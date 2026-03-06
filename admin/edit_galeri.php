<?php
session_start();
include("../koneksi.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Ambil data galeri berdasarkan ID
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan.";
    exit();
}

// Proses Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deskripsi = $_POST['deskripsi'];
    $newFile = $_FILES['gambar']['name'];

    if ($newFile) {
        // Hapus gambar lama
        $oldPath = "../uploads/" . $data['image_name'];
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }

        $newName = time() . '_' . basename($newFile);
        $targetDir = "../uploads/";
        $targetFile = $targetDir . $newName;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowedTypes)) {
            move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile);
            $stmt = $conn->prepare("UPDATE gallery SET image_name = ?, deskripsi = ? WHERE id = ?");
            $stmt->bind_param("ssi", $newName, $deskripsi, $id);
        }
    } else {
        // Jika tidak upload gambar baru
        $stmt = $conn->prepare("UPDATE gallery SET deskripsi = ? WHERE id = ?");
        $stmt->bind_param("si", $deskripsi, $id);
    }

    $stmt->execute();
    header("Location: dashboard.php?msg=updated");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Galeri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Edit Galeri</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label><br>
            <img src="../uploads/<?= htmlspecialchars($data['image_name']) ?>" width="150">
        </div>
        <div class="mb-3">
            <label class="form-label">Ganti Gambar (opsional)</label>
            <input type="file" name="gambar" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
