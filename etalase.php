<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'produsen') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql_toko = "SELECT id, nama_toko, asal_provinsi, cerita_sejarah FROM produsen_profiles WHERE user_id = '$user_id'";
$result_toko = mysqli_query($conn, $sql_toko);
$toko = mysqli_fetch_assoc($result_toko);
$produsen_id = $toko['id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Etalase Toko - NATIVE BITE</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; color: #333; }
        .container { width: 100% !important; max-width: 1200px !important; margin: 0 auto !important; padding: 20px; }
        .header-toko { background: linear-gradient(135deg, #e65100, #ffb300); color: white; padding: 30px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header-toko h1 { margin: 0 0 10px 0; }
        
        .produk-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .produk-card { background: white; border: 1px solid #ddd; border-radius: 8px; padding: 15px; text-align: center; }
        .produk-card img { width: 100%; height: 180px; object-fit: cover; border-radius: 5px; margin-bottom: 10px; }
        .harga { font-size: 1.2rem; font-weight: bold; color: #e65100; margin: 10px 0; }
        .stok-badge { background: #eee; padding: 3px 8px; border-radius: 4px; font-size: 0.85rem; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <div class="header-toko">
        <h1>🏪 <?php echo htmlspecialchars($toko['nama_toko']); ?></h1>
        <p>📍 Asal Daerah: <strong><?php echo htmlspecialchars($toko['asal_provinsi']); ?></strong></p>
        <p style="font-style: italic; opacity: 0.9;">"<?php echo htmlspecialchars($toko['cerita_sejarah']); ?>"</p>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Daftar Produk Anda</h2>
        <a href="tambah_produk.php" style="background-color: #2e7d32; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px; font-weight: bold;">+ Tambah Produk Baru</a>
    </div>

    <div class="produk-grid">
        <?php
        $sql_produk = "SELECT * FROM produk_kuliner WHERE produsen_id = '$produsen_id'";
        $result_produk = mysqli_query($conn, $sql_produk);

        if (mysqli_num_rows($result_produk) > 0) {
            while ($row = mysqli_fetch_assoc($result_produk)) {
                $gambar = !empty($row['file_gambar']) ? $row['file_gambar'] : 'default.jpg';
                ?>
                <div class="produk-card">
                    <img src="uploads/<?php echo $gambar; ?>" alt="Gambar Produk">
                    <h3 style="margin: 0 0 5px 0; font-size: 1.1rem;"><?php echo htmlspecialchars($row['nama_produk']); ?></h3>
                    <p style="margin: 0; color: #777; font-size: 0.9rem;"><?php echo htmlspecialchars($row['kategori']); ?></p>
                    <p class="harga">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                    <span class="stok-badge">Sisa Stok: <?php echo $row['stok']; ?></span>
                </div>
                <?php
            }
        } else {
            echo "<p style='grid-column: 1/-1; text-align: center; color: #888; padding: 40px; background: white; border-radius: 8px;'>Belum ada produk di etalase. Mulai tambahkan produk pertama Anda!</p>";
        }
        ?>
    </div>
</div>

</body>
</html>