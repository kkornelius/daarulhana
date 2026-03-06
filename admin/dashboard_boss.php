<?php
session_start();
include("../koneksi.php");

if (!isset($_SESSION['boss'])) {
    header("Location: login.php");
    exit();
}

// Query untuk mendapatkan data pendaftar
$pendaftar = $conn->query("SELECT * FROM pendaftar");
if (!$pendaftar) {
    die("Error dalam query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Super Admin PAUD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    <style>
        .table-responsive {
            overflow-x: auto;
        }
        .table img {
            max-width: 80px;
            height: auto;
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="dashboard_boss.php">Super Admin PAUD</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Web Paud</a></li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-white bg-danger px-3 rounded" href="logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Konten Utama -->
<div class="container py-5">
    <h2 class="mb-4">Selamat datang, <?= htmlspecialchars($_SESSION['boss']) ?>!</h2>
    <h3 class="mb-4">Data Pendaftar</h3>
    <hr>
    <a href="export_pdf.php" class="btn btn-danger mb-3">Download PDF</a>
    
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-info">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Tempat, Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Orang Tua</th>
                    <th>Telepon</th>
                    <th>Foto</th>
                    <th>Status</th> <!-- Kolom Status -->
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while ($row = $pendaftar->fetch_assoc()): 
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td><?= htmlspecialchars($row['tempat_lahir']) . ', ' . htmlspecialchars($row['tanggal_lahir']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                        <td>
                            Ayah: <?= htmlspecialchars($row['ayah']) ?><br>
                            Ibu: <?= htmlspecialchars($row['ibu']) ?>
                        </td>
                        <td><?= htmlspecialchars($row['telepon']) ?></td>
                        <td>
                            <?php if (!empty($row['foto'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>" class="img-thumbnail">
                            <?php else: ?>
                                <em>Tidak ada</em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                                $status = $row['status'];
                                $badge = 'secondary';
                                if ($status == 'Diterima') $badge = 'success';
                                elseif ($status == 'Ditolak') $badge = 'danger';
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($status) ?></span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
