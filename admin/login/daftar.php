<?php
session_start();
include '../../koneksi.php'; // Sesuaikan dengan path koneksi kamu

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['register_user'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Cek apakah email sudah terdaftar
    $stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      $error = "Email sudah terdaftar!";
    } else {
      // Hash password sebelum disimpan
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
      $insert = $conn->prepare("INSERT INTO user (email, password) VALUES (?, ?)");
      $insert->bind_param("ss", $email, $password); // Simpan password asli


      if ($insert->execute()) {
        $success = "Pendaftaran berhasil! Silakan login.";
      } else {
        $error = "Pendaftaran gagal. Silakan coba lagi.";
      }
    }
  }
}
?>

<!doctype html>
<html lang="en">

<head>
  <title>Daftar User PAUD</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <section class="ftco-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 text-center mb-5">
          <h2 class="heading-section">Form Pendaftaran User</h2>
        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="login-wrap p-4 p-md-5">
            <div class="icon d-flex align-items-center justify-content-center">
              <span class="fa fa-user-plus"></span>
            </div>
            <h3 class="text-center mb-4">Daftar User Baru</h3>

            <?php if ($error): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
              <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form action="" method="POST" class="login-form">
              <div class="form-group">
                <input type="email" name="email" class="form-control rounded-left" placeholder="Email" required>
              </div>
              <div class="form-group d-flex">
                <input type="password" name="password" class="form-control rounded-left" placeholder="Password" required>
              </div>
              <div class="form-group">
                <button type="submit" name="register_user" class="btn btn-success rounded submit p-3 px-5 w-100">DAFTAR</button>
              </div>
              <div class="form-group text-center mt-3">
                Sudah Punya Akun? <a href="login_user.php">Login Disini!</a>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="js/jquery.min.js"></script>
  <script src="js/popper.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/main.js"></script>
</body>

</html>