<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'produsen') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pesan = "";

$query_toko = mysqli_query($conn, "SELECT id FROM produsen_profiles WHERE user_id = '$user_id'");
$toko = mysqli_fetch_assoc($query_toko);
$produsen_id = $toko['id'];

if (isset($_POST['simpan_produk'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    $nama_file = $_FILES['foto_produk']['name'];
    $tmp_file = $_FILES['foto_produk']['tmp_name'];
    
    if (!empty($nama_file)) {
        $nama_file_baru = time() . "_" . $nama_file;
        $path = "uploads/" . $nama_file_baru;
        
        if(move_uploaded_file($tmp_file, $path)) {
            $sql = "INSERT INTO produk_kuliner (produsen_id, nama_produk, kategori, harga, stok, file_gambar, is_native_verified) 
                    VALUES ('$produsen_id', '$nama_produk', '$kategori', '$harga', '$stok', '$nama_file_baru', 1)";
        } else {
            $pesan = "<div class='alert error'>Gagal mengunggah gambar.</div>";
        }
    } else {
        $sql = "INSERT INTO produk_kuliner (produsen_id, nama_produk, kategori, harga, stok, is_native_verified) 
                VALUES ('$produsen_id', '$nama_produk', '$kategori', '$harga', '$stok', 1)";
    }

    if (isset($sql) && mysqli_query($conn, $sql)) {
        $pesan = "<div class='alert success'>Produk berhasil ditambahkan ke etalase!</div>";
    } elseif(empty($pesan)) {
        $pesan = "<div class='alert error'>Terjadi kesalahan: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - NATIVE BITE</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; color: #333; }
        .container { width: 100% !important; max-width: 800px !important; margin: 0 auto !important; padding: 40px 20px; }
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .form-box h2 { color: #2e7d32; margin-top: 0; border-bottom: 2px solid #e8f5e9; padding-bottom: 10px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-size: 1rem; }
        .btn-submit { width: 100%; padding: 15px; background-color: #2e7d32; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1.1rem; transition: 0.3s; }
        .btn-submit:hover { background-color: #1b5e20; }
        
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <div class="form-box">
        <h2>📦 Tambah Produk Baru</h2>
        <?php echo $pesan; ?>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Produk Kuliner</label>
                <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Rendang Daging Sapi Premium" required>
            </div>
            
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Makanan Berat">Makanan Berat</option>
                    <option value="Camilan">Camilan / Jajanan</option>
                    <option value="Minuman">Minuman Tradisional</option>
                    <option value="Bumbu">Bumbu Kemasan</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" placeholder="Contoh: 50000" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Stok Awal</label>
                    <input type="number" name="stok" class="form-control" placeholder="Contoh: 20" required>
                </div>
            </div>

            <div class="form-group">
                <label>Unggah Foto Produk (Opsional)</label>
                <input type="file" name="foto_produk" class="form-control" accept="image/*">
                <small style="color: #888;">*Format gambar yang disarankan: JPG atau PNG.</small>
            </div>
            
            <button type="submit" name="simpan_produk" class="btn-submit">Simpan ke Etalase</button>
        </form>
    </div>
</div>

</body>
</html>