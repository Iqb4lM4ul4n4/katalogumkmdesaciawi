<?php
session_start();
//include "koneksi.php"; // file koneksi ke database

// Proses login
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // gunakan md5 atau bcrypt sesuai kebutuhan

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        // Simpan session
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role']; // admin / user

        // Arahkan sesuai role
        if ($data['role'] == "admin") {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/index.php");
        }
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - UMKM Desa Ciawi</title>
  <script src="index.php"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <!-- Card Login -->
  <div class="bg-white shadow-2xl rounded-2xl w-full max-w-md p-8">
    
    <!-- Logo / Judul -->
    <div class="text-center mb-6">
      <div class="flex justify-center mb-3">
        <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
          UMKM
        </div>
      </div>
      <h1 class="text-2xl font-bold text-gray-800">Login ke UMKM Desa Ciawi</h1>
      <p class="text-gray-500 text-sm">Masuk untuk mengelola akun Anda</p>
    </div>

    <!-- Notifikasi error -->
    <?php if (isset($error)) { ?>
      <div class="bg-red-100 text-red-700 px-4 py-2 mb-4 rounded-lg">
        <?= $error ?>
      </div>
    <?php } ?>

    <!-- Form -->
    <form action="" method="POST" class="space-y-5">
      <div>
        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
        <input type="text" id="username" name="username" placeholder="Masukkan Username" required
          class="mt-2 w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan Password" required
          class="mt-2 w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <!-- Tombol Login -->
      <button type="submit" name="login"
        class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-semibold shadow-md transition transform hover:scale-105">
        Masuk
      </button>
    </form>

    <!-- Link bawah -->
    <div class="mt-6 text-center">
      <p class="text-sm text-gray-600">Belum punya akun?
        <a href="register.php" class="text-green-600 font-semibold hover:underline">Daftar Sekarang</a>
      </p>
    </div>
  </div>

</body>
</html>
