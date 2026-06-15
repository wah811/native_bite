<?php
session_start();
include 'koneksi.php';

$pesan = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Cek user di database
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Simpan data ke Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role']; // 'konsumen' atau 'produsen'

        // Redirect ke beranda
        header("Location: index.php");
        exit();
    } else {
        $pesan = "<div style='color: red; margin-bottom: 15px;'>Email atau password salah!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - NATIVE BITE</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        .login-box h2 { color: #e65100; margin-top: 0; }
        .form-control { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-login { width: 100%; padding: 12px; background-color: #e65100; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-login:hover { background-color: #bf4300; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login NATIVE BITE</h2>
    <?php echo $pesan; ?>
    <form action="" method="POST">
        <input type="email" name="email" class="form-control" placeholder="Email Anda" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" name="login" class="btn-login">Masuk</button>
    </form>
    <p style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
        Belum punya akun? <a href="register.php" style="color: #e65100; text-decoration: none; font-weight: bold;">Daftar di sini</a>
    </p>
</div>

</body>
</html>