<?php
session_start();
include '../../koneksi.php'; // sesuaikan path jika perlu

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['login_user'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Ambil data user berdasarkan email
    $stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
      $user = $result->fetch_assoc();

      // Gunakan password_verify jika password di-hash
      if ($password === $user['password']) {
        $_SESSION['user'] = $user['email'];
        header("Location: ../../ppdb.php"); // sesuaikan halaman dashboard
        exit();
      } else {
        $error = "Password salah!";
      }
    } else {
      $error = "Email belum terdaftar!";
    }
  }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <title>Login User PAUD</title>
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
            <h2 class="heading-section">Login User</h2>
          </div>
        </div>
        <div class="row justify-content-center">
          <div class="col-md-6 col-lg-5">
            <div class="login-wrap p-4 p-md-5">
              <div class="icon d-flex align-items-center justify-content-center">
                <span class="fa fa-user-o"></span>
              </div>
              <h3 class="text-center mb-4">User PAUD</h3>

              <!-- Notifikasi Error -->
              <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                  <?= htmlspecialchars($error) ?>
                </div>
              <?php endif; ?>

              <form action="" method="POST" class="login-form">
                <div class="form-group">
                  <input type="email" name="email" class="form-control rounded-left" placeholder="Email" required>
                </div>
                <div class="form-group d-flex">
                  <input type="password" name="password" class="form-control rounded-left" placeholder="Password" required>
                </div>
                <div class="form-group d-md-flex">
                  <div class="text-md-right w-100">
                    <a href="daftar.php">Buat Akun Disini!</a>
                  </div>
                </div>
                <div class="form-group">
                  <button type="submit" name="login_user" class="btn btn-primary rounded submit p-3 px-5">MASUK</button>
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
