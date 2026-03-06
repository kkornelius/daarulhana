<?php
// Mulai session dan koneksi database
session_start();
include 'koneksi.php'; // Sesuaikan dengan path koneksi database Anda

$success = '';
$error = '';

// Proses form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nama = $_POST['nama'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $tempat_lahir = $_POST['tempat_lahir'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $ayah = $_POST['ayah'] ?? '';
    $ibu = $_POST['ibu'] ?? '';
    $telepon = $_POST['telepon'] ?? '';
    
    // Validasi data
    if (empty($nama) || empty($alamat) || empty($tempat_lahir) || empty($tanggal_lahir) || 
        empty($jenis_kelamin) || empty($ayah) || empty($ibu) || empty($telepon)) {
        $error = "Semua field wajib diisi!";
    } elseif (!preg_match('/^\d{10,13}$/', $telepon)) {
        $error = "Nomor telepon harus berupa angka 10-13 digit!";
    } else {
        // Proses upload foto
        $foto_name = '';
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            
            // Buat folder jika belum ada
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_tmp = $_FILES['foto']['tmp_name'];
            $file_name = $_FILES['foto']['name'];
            $file_size = $_FILES['foto']['size'];
            $file_type = $_FILES['foto']['type'];
            
            // Validasi file
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $max_size = 2 * 1024 * 1024; // 2MB
            
            if (!in_array($file_type, $allowed_types)) {
                $error = "Format file tidak didukung! Gunakan JPG, JPEG, PNG, atau GIF.";
            } elseif ($file_size > $max_size) {
                $error = "Ukuran file terlalu besar! Maksimal 2MB.";
            } else {
                // Generate nama file unik
                $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
                $foto_name = 'foto_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                $foto_path = $upload_dir . $foto_name;
                
                if (!move_uploaded_file($file_tmp, $foto_path)) {
                    $error = "Gagal mengupload foto!";
                }
            }
        }
        
        // Jika tidak ada error, simpan ke database
        if (empty($error)) {
            try {
                // Insert data ke database
                $sql = "INSERT INTO pendaftar (nama, alamat, tempat_lahir, tanggal_lahir, jenis_kelamin, ayah, ibu, telepon, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssssss", $nama, $alamat, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $ayah, $ibu, $telepon, $foto_name);
                
                if ($stmt->execute()) {
                    $success = "Pendaftaran berhasil! Data telah tersimpan.";
                    // Reset form values
                    $nama = $alamat = $tempat_lahir = $tanggal_lahir = $jenis_kelamin = $ayah = $ibu = $telepon = '';
                } else {
                    $error = "Gagal menyimpan data. Silakan coba lagi.";
                    // Hapus foto jika gagal insert
                    if (!empty($foto_name) && file_exists($upload_dir . $foto_name)) {
                        unlink($upload_dir . $foto_name);
                    }
                }
                
                $stmt->close();
            } catch (Exception $e) {
                $error = "Terjadi kesalahan: " . $e->getMessage();
                // Hapus foto jika gagal insert
                if (!empty($foto_name) && file_exists($upload_dir . $foto_name)) {
                    unlink($upload_dir . $foto_name);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Daarul Hana - Formulir Pendaftaran</title>
	<link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
	<link rel="apple-touch-icon" href="images/apple-touch-icon.png">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/responsive.css">
	<link rel="stylesheet" href="css/custom.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>
		.form-container {
			background: #fff;
			padding: 40px;
			border-radius: 10px;
			box-shadow: 0 0 20px rgba(0,0,0,0.1);
			margin: 30px 0;
		}
		.form-group label {
			font-weight: 600;
			color: #333;
			margin-bottom: 8px;
		}
		.form-control {
			border: 2px solid #e9ecef;
			border-radius: 8px;
			padding: 12px 15px;
			font-size: 16px;
			transition: all 0.3s ease;
		}
		.form-control:focus {
			border-color: #007bff;
			box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
		}
		.btn-primary {
			background: linear-gradient(45deg, #007bff, #0056b3);
			border: none;
			padding: 12px 30px;
			font-size: 16px;
			font-weight: 600;
			border-radius: 8px;
			transition: all 0.3s ease;
		}
		.btn-primary:hover {
			transform: translateY(-2px);
			box-shadow: 0 5px 15px rgba(0,123,255,0.4);
		}
		.btn-secondary {
			background: #6c757d;
			border: none;
			padding: 12px 30px;
			font-size: 16px;
			font-weight: 600;
			border-radius: 8px;
		}
		.alert {
			border-radius: 8px;
			border: none;
			padding: 15px 20px;
			margin-bottom: 25px;
		}
		.section-title {
			color: #007bff;
			border-bottom: 3px solid #007bff;
			padding-bottom: 10px;
			margin-bottom: 25px;
		}
		.required {
			color: #dc3545;
		}
		.page-breadcrumb {
			background: linear-gradient(45deg, #007bff, #0056b3);
			color: white;
			padding: 80px 0;
		}
		.heading-title h2 {
			color: #333;
			margin-bottom: 15px;
		}
		.photo-upload {
			border: 2px dashed #dee2e6;
			border-radius: 8px;
			padding: 20px;
			text-align: center;
			transition: all 0.3s ease;
			cursor: pointer;
		}
		.photo-upload:hover {
			border-color: #007bff;
			background-color: #f8f9ff;
		}
		.photo-upload.drag-over {
			border-color: #007bff;
			background-color: #e3f2fd;
		}
		.photo-preview {
			max-width: 200px;
			max-height: 200px;
			border-radius: 8px;
			margin: 10px auto;
			display: none;
		}
		.file-info {
			font-size: 14px;
			color: #666;
			margin-top: 10px;
		}
	</style>
</head>

<body>

	<!-- Start header -->
	<header class="top-navbar">
		<nav class="navbar navbar-expand-lg navbar-light bg-light">
			<div class="container">
				<a class="navbar-brand" href="index.php">
					<img src="images/logo.png" alt="logo" style="height: 80px;">
				</a>

				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbars-rs-food" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbars-rs-food">
					<ul class="navbar-nav ml-auto">
						<li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
						<li class="nav-item"><a class="nav-link" href="about.php">Tentang</a></li>
						<li class="nav-item"><a class="nav-link" href="menu.php">Guru - Guru</a></li>
						<li class="nav-item"><a class="nav-link" href="review.php">Galeri</a></li>
						<li class="nav-item"><a class="nav-link" href="spp.php">BIAYA</a></li>
						<li class="nav-item active"><a class="nav-link" href="admin/login/login_user.php">PPDB</a></li>
						<li class="nav-item"><a class="nav-link" href="contact.php">Kontak</a></li>
						<a class="nav-link btn btn-danger btn-sm text-white" href="admin/logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
					</ul>
				</div>
			</div>
		</nav>
	</header>
	<!-- End header -->

	<!-- Start All Pages -->
	<div class="all-page-title page-breadcrumb">
		<div class="container text-center">
			<div class="row">
				<div class="col-lg-12">
					<h1>Formulir Pendaftaran</h1>
				</div>
			</div>
		</div>
	</div>
	<!-- End All Pages -->

	<!-- Start Form -->
	<div class="gallery-box">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="heading-title text-center">
						<h2>Isi Formulir Pendaftaran</h2>
						<p>Silakan lengkapi data berikut untuk mendaftarkan anak Anda di PAUD Daarul Hana</p>
					</div>
				</div>
			</div>
			
			<div class="row justify-content-center">
				<div class="col-lg-8">
					<div class="form-container">
						
						<!-- Alert Messages -->
						<?php if ($success): ?>
							<div class="alert alert-success">
								<i class="fa fa-check-circle"></i> <strong>Berhasil!</strong> <?= htmlspecialchars($success) ?>
							</div>
						<?php endif; ?>
						
						<?php if ($error): ?>
							<div class="alert alert-danger">
								<i class="fa fa-exclamation-triangle"></i> <strong>Error!</strong> <?= htmlspecialchars($error) ?>
							</div>
						<?php endif; ?>

						<form method="POST" action="" enctype="multipart/form-data">
							
							<!-- Data Anak -->
							<h4 class="section-title">Data Anak</h4>
							
							<div class="form-group">
								<label for="nama">Nama Lengkap Anak <span class="required">*</span></label>
								<input type="text" class="form-control" id="nama" name="nama" required 
								       value="<?= htmlspecialchars($nama ?? '') ?>" 
								       placeholder="Masukkan nama lengkap anak">
							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label for="tempat_lahir">Tempat Lahir <span class="required">*</span></label>
										<input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required 
										       value="<?= htmlspecialchars($tempat_lahir ?? '') ?>" 
										       placeholder="Tempat lahir">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label for="tanggal_lahir">Tanggal Lahir <span class="required">*</span></label>
										<input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required
										       value="<?= htmlspecialchars($tanggal_lahir ?? '') ?>">
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="jenis_kelamin">Jenis Kelamin <span class="required">*</span></label>
								<select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
									<option value="">Pilih Jenis Kelamin</option>
									<option value="L" <?= (isset($jenis_kelamin) && $jenis_kelamin == 'L') ? 'selected' : '' ?>>Laki-laki</option>
									<option value="P" <?= (isset($jenis_kelamin) && $jenis_kelamin == 'P') ? 'selected' : '' ?>>Perempuan</option>
								</select>
							</div>

							<div class="form-group">
								<label for="alamat">Alamat Lengkap <span class="required">*</span></label>
								<textarea class="form-control" id="alamat" name="alamat" rows="3" required 
								          placeholder="Masukkan alamat lengkap"><?= htmlspecialchars($alamat ?? '') ?></textarea>
							</div>

							<!-- Upload Foto -->
							<div class="form-group">
								<label for="foto">Foto Anak</label>
								<div class="photo-upload" onclick="document.getElementById('foto').click()">
									<input type="file" id="foto" name="foto" accept="image/*" style="display: none;">
									<i class="fa fa-camera fa-3x text-muted"></i>
									<p class="mt-2 mb-0">Klik untuk memilih foto atau drag & drop</p>
									<small class="text-muted">Format: JPG, JPEG, PNG, GIF (Maks. 2MB)</small>
									<img id="photo-preview" class="photo-preview" alt="Preview">
									<div id="file-info" class="file-info"></div>
								</div>
							</div>

							<!-- Data Orang Tua -->
							<h4 class="section-title mt-4">Data Orang Tua</h4>
							
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label for="ayah">Nama Ayah <span class="required">*</span></label>
										<input type="text" class="form-control" id="ayah" name="ayah" required 
										       value="<?= htmlspecialchars($ayah ?? '') ?>" 
										       placeholder="Nama lengkap ayah">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label for="ibu">Nama Ibu <span class="required">*</span></label>
										<input type="text" class="form-control" id="ibu" name="ibu" required 
										       value="<?= htmlspecialchars($ibu ?? '') ?>" 
										       placeholder="Nama lengkap ibu">
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="telepon">Nomor Telepon/HP <span class="required">*</span></label>
								<input type="tel" class="form-control" id="telepon" name="telepon" required 
								       value="<?= htmlspecialchars($telepon ?? '') ?>" 
								       placeholder="Contoh: 08123456789" pattern="[0-9]{10,13}">
								<small class="form-text text-muted">Masukkan nomor telepon yang aktif (10-13 digit)</small>
							</div>

							<!-- Tombol Submit -->
							<div class="text-center mt-4">
								<button type="submit" class="btn btn-primary btn-lg">
									<i class="fa fa-paper-plane"></i> Daftar Sekarang
								</button>
								<button type="reset" class="btn btn-secondary btn-lg ml-3">
									<i class="fa fa-refresh"></i> Reset Form
								</button>
							</div>

						</form>
					</div>
				</div>
			</div>

		</div>
	</div>
	<!-- End Form -->

	<!-- Start Footer -->
	<footer class="footer-area bg-f">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<h3>About Us</h3>
					<p>PAUD DAARUL HANA yang terletak di JL. M.TOHA RT.05/02 KEL. RAWA BUNTU KEC. SERPONG TANGSEL-BANTEN yang menyediakan kualitas pendidikan yang pastinya berkualitas tinggi dengan berbagai aktivitas lainnya.</p>
				</div>
				<div class="col-lg-3 col-md-6">
					<h3>Contact information</h3>
					<p class="lead">Jalan. M.TOHA RT.05/02 KEL. RAWA BUNTU KEC. SERPONG TANGSEL-BANTEN</p>
					<p class="lead"><a href="#"> +62 878-7864-6240 </a></p>
					<p><a href="#"> paud.daarulhana@gmail.com</a></p>
				</div>
				<div class="col-lg-3 col-md-6">
					<h3>Opening hours</h3>
					<p>Senin s/d Kamis <br>Buka Jam 08:30 - 10:30 WIB</p>
				</div>
			</div>
		</div>
		<div class="copyright">
			<div class="container">
				<div class="row">
				<div class="col-lg-12 text-center">
					<p class="company-name">&copy;<a href="#">Paud Daarul Hana</a> Design By : <a href="#">Kelompok</a></p>
					<img src="images/logo.png" alt="" width="150" height="120" style="opacity: 0.5;" />
				</div>
				</div>
			</div>
		</div>
	</footer>
	<!-- End Footer -->

	<!-- Back to top button -->
	<a href="#" id="back-to-top" title="Back to top" style="display: none;"><i class="fa fa-paper-plane-o" aria-hidden="true"></i></a>

	<!-- JS files -->
	<script src="js/jquery-3.2.1.min.js"></script>
	<script src="js/popper.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/custom.js"></script>

	<script>
		// Phone number validation
		document.getElementById('telepon').addEventListener('input', function() {
			const value = this.value;
			if (value && (value.length < 10 || value.length > 13 || !/^\d+$/.test(value))) {
				this.setCustomValidity('Nomor telepon harus berupa angka 10-13 digit');
			} else {
				this.setCustomValidity('');
			}
		});

		// Photo upload handling
		const fotoInput = document.getElementById('foto');
		const photoPreview = document.getElementById('photo-preview');
		const fileInfo = document.getElementById('file-info');
		const uploadArea = document.querySelector('.photo-upload');

		fotoInput.addEventListener('change', function() {
			handleFileSelect(this.files[0]);
		});

		// Drag and drop functionality
		uploadArea.addEventListener('dragover', function(e) {
			e.preventDefault();
			this.classList.add('drag-over');
		});

		uploadArea.addEventListener('dragleave', function(e) {
			e.preventDefault();
			this.classList.remove('drag-over');
		});

		uploadArea.addEventListener('drop', function(e) {
			e.preventDefault();
			this.classList.remove('drag-over');
			const files = e.dataTransfer.files;
			if (files.length > 0) {
				fotoInput.files = files;
				handleFileSelect(files[0]);
			}
		});

		function handleFileSelect(file) {
			if (file) {
				// Validate file type
				const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
				if (!allowedTypes.includes(file.type)) {
					alert('Format file tidak didukung! Gunakan JPG, JPEG, PNG, atau GIF.');
					fotoInput.value = '';
					return;
				}

				// Validate file size (2MB)
				const maxSize = 2 * 1024 * 1024;
				if (file.size > maxSize) {
					alert('Ukuran file terlalu besar! Maksimal 2MB.');
					fotoInput.value = '';
					return;
				}

				// Show preview
				const reader = new FileReader();
				reader.onload = function(e) {
					photoPreview.src = e.target.result;
					photoPreview.style.display = 'block';
				};
				reader.readAsDataURL(file);

				// Show file info
				const fileSize = (file.size / 1024 / 1024).toFixed(2);
				fileInfo.innerHTML = `<strong>${file.name}</strong><br>Ukuran: ${fileSize} MB`;
			}
		}

		// Reset form functionality
		document.querySelector('button[type="reset"]').addEventListener('click', function() {
			photoPreview.style.display = 'none';
			fileInfo.innerHTML = '';
		});

		// Auto-hide success message after 5 seconds
		<?php if ($success): ?>
		setTimeout(function() {
			const successAlert = document.querySelector('.alert-success');
			if (successAlert) {
				successAlert.style.transition = 'opacity 0.5s';
				successAlert.style.opacity = '0';
				setTimeout(() => successAlert.style.display = 'none', 500);
			}
		}, 5000);
		<?php endif; ?>
	</script>

</body>

</html>