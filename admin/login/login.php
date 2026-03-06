<?php
session_start();
include '../../koneksi.php'; // sesuaikan path jika file ini di luar folder login

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Login Admin
  if (isset($_POST['login_admin'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
      $admin = $result->fetch_assoc();
      if ($password === $admin['password']) { // Ganti dengan password_verify kalau pakai hash
        $_SESSION['admin'] = $admin['username'];
        header("Location: ../dashboard.php");
        exit();
      } else {
        $error = "Password admin salah!";
      }
    } else {
      $error = "Username admin tidak ditemukan!";
    }

    // Login Boss
  } elseif (isset($_POST['login_boss'])) {
    $username = $_POST['username2'] ?? '';
    $password = $_POST['password2'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM boss WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
      $boss = $result->fetch_assoc();
      if ($password === $boss['password']) { // Ganti dengan password_verify kalau pakai hash
        $_SESSION['boss'] = $boss['username'];
        header("Location: ../dashboard_boss.php");
        exit();
      } else {
        $error = "Password boss salah!";
      }
    } else {
      $error = "Username boss tidak ditemukan!";
    }
  }
}
?>

<!doctype html>
<html lang="en">

<head>
  <title>Login Admin</title>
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
          <h2 class="heading-section">Admin PAUD</h2>
        </div>
      </div>
      <div class="row justify-content-center">
        <!-- Form Kiri -->
        <div class="col-md-6 col-lg-5">
          <div class="login-wrap p-4 p-md-5">
            <div class="icon d-flex align-items-center justify-content-center">
              <span class="fa fa-user-o"></span>
            </div>
            <h3 class="text-center mb-4">Form Login Admin</h3>

            <?php if (!empty($error)): ?>
              <div class="alert alert-danger" role="alert"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" class="login-form">
              <div class="form-group">
                <input type="text" name="username" class="form-control rounded-left" placeholder="Username" required>
              </div>
              <div class="form-group d-flex">
                <input type="password" name="password" class="form-control rounded-left" placeholder="Password" required>
              </div>
              <div class="form-group">
                <button type="submit" name="login_admin" class="btn btn-primary rounded submit p-3 px-5">MASUK</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Form Kanan -->
        <div class="col-md-6 col-lg-5">
          <div class="login-wrap p-4 p-md-5">
            <div class="icon d-flex align-items-center justify-content-center">
              <span class="fa fa-user-o"></span>
            </div>
            <h3 class="text-center mb-4">Form Login Boss</h3>

            <form method="POST" class="login-form">
              <div class="form-group">
                <input type="text" name="username2" class="form-control rounded-left" placeholder="Username" required>
              </div>
              <div class="form-group d-flex">
                <input type="password" name="password2" class="form-control rounded-left" placeholder="Password" required>
              </div>
              <div class="form-group">
                <button type="submit" name="login_boss" class="btn btn-success rounded submit p-3 px-5">MASUK</button>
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