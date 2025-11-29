<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = "SELECT id, password, role FROM user WHERE username = '$username'";
  $result = mysqli_query($conn, $query);

  if ($row = mysqli_fetch_assoc($result)) {

    if ($password === $row['password']) {
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['role'] = $row['role'];
      $_SESSION['login_success'] = true; // Menandai login berhasil

      $redirect = ($row['role'] === 'admin') ? 'admin/index.php' : 'user/dashboard.php';

      echo "<script>
                localStorage.setItem('login_success', 'true');
                localStorage.setItem('role', '{$row['role']}');
                window.location.href = '$redirect';
            </script>";
      exit;
    }
  }

  $error = "Username atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" type="text/css" href="./style.css" />
  <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>

</head>

<body>
  <div class="container">
    <div class="forms-container">
      <div class="signin-signup">
        <form method="POST" class="sign-in-form">
          <h2 class="title">Sign In</h2>
          <div class="input-field">
            <i class="fas fa-user"></i>
            <input type="text" name="username" id="username" placeholder="Username" required />
          </div>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" id="password" placeholder="Password" required />
          </div>
          <input type="submit" value="Login" class="btn solid" />
          <?php if (isset($error)) : ?>
            <p class="text-danger text-center mt-2">
              <?= $error ?>
            </p>
          <?php endif; ?>

        </form>


        <form action="" class="sign-up-form">
          <h2 class="title">Sign Up</h2>
          <div class="input-field">
            <i class="fas fa-user"></i>
            <input type="text" placeholder="Username" />
          </div>
          <div class="input-field">
            <i class="fas fa-envelope"></i>
            <input type="email" placeholder="Email" />
          </div>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" placeholder="Password" />
          </div>
          <input type="submit" value="Sign Up" class="btn solid" />
        </form>
      </div>
    </div>
    <div class="panels-container">

      <div class="panel left-panel">
        <div class="content">
          <h3>Miror</h3>
          <p>Monitoring Peminjaman Kendaraan Oprasional</p>
          <!-- <button class="btn transparent" id="sign-up-btn">Sign Up</button> -->
        </div>
        <img src="./img/log.svg" class="image" alt="">
      </div>

      <div class="panel right-panel">
        <div class="content">
          <h3>Sudah Punya Akun?</h3>
          <p>Silahkan Login Untuk Masuk Kedalam Website</p>
          <button class="btn transparent" id="sign-in-btn">Sign In</button>
        </div>
        <img src="./img/register.svg" class="image" alt="">
      </div>
    </div>
  </div>

  <script src="./app.js"></script>
</body>

</html>