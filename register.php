<?php
include 'koneksi.php';
$pesan = "";

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // Di sistem nyata, password ini harus di-hash (misal pakai password_hash)
    $role = $_POST['role'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat_lengkap']);

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $pesan = "<div class='alert error'>Email sudah terdaftar! Silakan gunakan email lain.</div>";
    } else {
        // Masukkan data ke tabel users
        $sql_user = "INSERT INTO users (nama, email, password, role, alamat_lengkap) 
                     VALUES ('$nama', '$email', '$password', '$role', '$alamat')";
        
        if (mysqli_query($conn, $sql_user)) {
            // Mengambil ID user yang baru saja dibuat
            $user_id_baru = mysqli_insert_id($conn);

            // Jika yang mendaftar adalah PRODUSEN, otomatis buatkan profil tokonya
            if ($role == 'produsen') {
                $nama_toko = mysqli_real_escape_string($conn, $_POST['nama_toko']);
                $asal_provinsi = mysqli_real_escape_string($conn, $_POST['asal_provinsi']);
                $cerita = "Belum ada cerita budaya yang ditambahkan.";

                $sql_toko = "INSERT INTO produsen_profiles (user_id, nama_toko, asal_provinsi, cerita_sejarah) 
                             VALUES ('$user_id_baru', '$nama_toko', '$asal_provinsi', '$cerita')";
                mysqli_query($conn, $sql_toko);
            }

            $pesan = "<div class='alert success'>Pendaftaran berhasil! Silakan <a href='login.php'>Login di sini</a>.</div>";
        } else {
            $pesan = "<div class='alert error'>Terjadi kesalahan: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        .register-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        .register-box h2 { color: #e65100; margin-top: 0; text-align: center; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.9rem; color: #555; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-register { width: 100%; padding: 12px; background-color: #e65100; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .btn-register:hover { background-color: #bf4300; }
        .alert { padding: 12px; margin-bottom: 15px; border-radius: 5px; font-size: 0.9rem; text-align: center; }
        .alert.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .hidden { display: none; }
        .toko-section { background-color: #fff8e1; padding: 15px; border-radius: 5px; border-left: 4px solid #ffb300; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Buat Akun NATIVE BITE</h2>
    <?php echo $pesan; ?>
    
    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email aktif" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Buat password" required>
        </div>
        <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea name="alamat_lengkap" class="form-control" rows="2" placeholder="Alamat pengiriman / domisili" required></textarea>
        </div>
        <div class="form-group">
            <label>Daftar Sebagai</label>
            <select name="role" id="role-select" class="form-control" required onchange="cekRole()">
                <option value="konsumen">Pembeli (Konsumen)</option>
                <option value="produsen">Penjual (UMKM Kuliner)</option>
            </select>
        </div>

        <div id="form-toko" class="hidden toko-section">
            <p style="margin-top:0; font-size:0.85rem; color:#b78103; font-weight:bold;">Informasi Toko UMKM Anda:</p>
            <div class="form-group">
                <label>Nama Toko</label>
                <input type="text" name="nama_toko" id="input_nama_toko" class="form-control" placeholder="Contoh: Rendang Nenek">
            </div>
            <div class="form-group">
                <label>Asal Provinsi</label>
                <input type="text" name="asal_provinsi" id="input_asal_provinsi" class="form-control" placeholder="Contoh: Sumatera Barat">
            </div>
        </div>

        <button type="submit" name="register" class="btn-register">Daftar Sekarang</button>
    </form>
    
    <p style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
        Sudah punya akun? <a href="login.php" style="color: #e65100; text-decoration: none; font-weight: bold;">Masuk di sini</a>
    </p>
</div>

<script>
// Fungsi JavaScript untuk menampilkan/menyembunyikan form detail toko
function cekRole() {
    var role = document.getElementById("role-select").value;
    var formToko = document.getElementById("form-toko");
    var namaToko = document.getElementById("input_nama_toko");
    var asalProv = document.getElementById("input_asal_provinsi");

    if (role === "produsen") {
        formToko.classList.remove("hidden");
        namaToko.setAttribute("required", "true");
        asalProv.setAttribute("required", "true");
    } else {
        formToko.classList.add("hidden");
        namaToko.removeAttribute("required");
        asalProv.removeAttribute("required");
    }
}
</script>

</body>
</html>