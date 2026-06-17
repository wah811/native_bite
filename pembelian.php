<?php
session_start();
include 'koneksi.php';

// PROTEKSI: Harus login untuk melihat riwayat pembelian
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Mengambil info user untuk form pembayaran "Beli Lagi"
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user_info = mysqli_fetch_assoc($query_user);

// Logika jika tombol "Konfirmasi & Bayar" (Beli Lagi) ditekan di halaman ini
$notifikasi_pembayaran = "";
if (isset($_POST['proses_bayar'])) {
    $produk_id = $_POST['produk_id'];
    $total_bayar = $_POST['total_bayar'];

    $sql_order = "INSERT INTO orders (user_id, produk_id, total_bayar, status_pengiriman, status_dana) 
                  VALUES ('$user_id', '$produk_id', '$total_bayar', 'DIPROSES', 'DITAHAN')";
    
    if (mysqli_query($conn, $sql_order)) {
        $notifikasi_pembayaran = "<div class='alert success'>
            <strong>Pembelian Ulang Berhasil!</strong><br>
            Pesanan Anda sedang diproses dan masuk ke dalam daftar riwayat di bawah ini.
        </div>";
    } else {
        $notifikasi_pembayaran = "<div class='alert error'>Gagal memproses pembayaran.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembelian Saya - NATIVE BITE</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background-color: #f4f6f9; color: #333; margin: 0; padding: 0; }
        .container { width: 100% !important;
            max-width: 1200px !important; 
            margin: 0 auto !important; 
            padding: 20px; }
        
        .header-title { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; border-bottom: 2px solid #e65100; padding-bottom: 10px; }
        .nav-back { color: #e65100; text-decoration: none; font-weight: bold; font-size: 1.1rem; }
        .nav-back:hover { text-decoration: underline; }
        
        /* Kartu Riwayat Pesanan */
        .order-card { background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; flex-wrap: wrap; gap: 20px; align-items: center; }
        .order-img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
        .order-details { flex-grow: 1; }
        .order-details h3 { margin: 0 0 5px 0; color: #111; }
        .toko-name { color: #777; font-size: 0.9rem; margin-bottom: 10px; }
        
        /* Status Badges */
        .status-badge { padding: 5px 10px; border-radius: 4px; font-size: 0.85rem; font-weight: bold; display: inline-block; margin-right: 10px; }
        .status-diproses { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .status-dikirim { background-color: #cce5ff; color: #004085; border: 1px solid #b8daff; }
        .status-selesai { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        .status-dana { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .dana-aman { background-color: #e2e3e5; color: #383d41; border: 1px solid #d6d8db; }

        /* Aksi */
        .order-action { text-align: right; min-width: 150px; }
        .total-harga { font-size: 1.2rem; font-weight: bold; color: #e65100; margin-bottom: 10px; display: block; }
        .btn-beli-lagi { background-color: #e65100; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-beli-lagi:hover { background-color: #bf4300; }

        /* Empty State */
        .empty-state { 
            text-align: center; 
            padding: 50px 20px; 
            background: white; 
            border-radius: 8px; 
            border: 1px dashed #ccc; 
            
            min-height: 75vh; 
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }        
        .checkout-section { background: #ffffff; border: 2px solid #e65100; padding: 20px; border-radius: 10px; margin-top: 30px; display: none; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-bottom: 10px; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">

    <?php echo $notifikasi_pembayaran; ?>

    <?php
    // Query mengambil riwayat pesanan (orders) di-JOIN dengan produk_kuliner dan produsen_profiles
    // Menggunakan ORDER BY id DESC agar pembelian terbaru muncul paling atas
    $sql_riwayat = "SELECT o.id as order_id, o.total_bayar, o.status_pengiriman, o.status_dana, o.created_at, 
                           p.id as produk_id, p.nama_produk, p.harga, 
                           pr.nama_toko
                    FROM orders o
                    JOIN produk_kuliner p ON o.produk_id = p.id
                    JOIN produsen_profiles pr ON p.produsen_id = pr.id
                    WHERE o.user_id = '$user_id'
                    ORDER BY o.id DESC";
                    
    $result = mysqli_query($conn, $sql_riwayat);

    // LOGIKA IF-ELSE: Jika ada data tampilkan kartu, jika tidak tampilkan pesan kosong
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            
            // Pewarnaan Badge Status Pengiriman
            $badge_pengiriman = "status-diproses";
            if ($row['status_pengiriman'] == 'DIKIRIM') $badge_pengiriman = "status-dikirim";
            if ($row['status_pengiriman'] == 'SELESAI') $badge_pengiriman = "status-selesai";

            // Pewarnaan Badge Status Dana (Escrow)
            $badge_dana = ($row['status_dana'] == 'DITAHAN') ? "status-dana" : "dana-aman";
            $text_dana = ($row['status_dana'] == 'DITAHAN') ? "Dana Ditahan (Escrow)" : "Dana Diteruskan ke Penjual";
            ?>
            
            <div class="order-card">
                
                <div class="order-details">
                    <h3><?php echo $row['nama_produk']; ?></h3>
                    <div class="toko-name">Toko: <strong><?php echo $row['nama_toko']; ?></strong> | Tanggal: <?php echo date('d-m-Y', strtotime($row['created_at'])); ?></div>
                    
                    <div>
                        <span class="status-badge <?php echo $badge_pengiriman; ?>">
                            📦 Pengiriman: <?php echo $row['status_pengiriman']; ?>
                        </span>
                        <span class="status-badge <?php echo $badge_dana; ?>">
                            🔒 <?php echo $text_dana; ?>
                        </span>
                    </div>
                </div>
                
                <div class="order-action">
                    <span class="total-harga">Rp <?php echo number_format($row['total_bayar'], 0, ',', '.'); ?></span>
                    
                    <button class="btn-beli-lagi" onclick="bukaPembayaran('<?php echo $row['produk_id']; ?>', '<?php echo addslashes($row['nama_produk']); ?>', '<?php echo $row['harga']; ?>')">
                        Beli Lagi
                    </button>
                </div>
            </div>

            <?php
        }
    } else {
        // TAMPILAN JIKA BELUM ADA PEMBELIAN
        ?>
        <div class="empty-state">
            <h2>🛒 Anda belum melakukan pembelian apa pun.</h2>
            <p style="color: #666; margin-bottom: 20px;">Jelajahi berbagai kuliner khas daerah nusantara dan dukung UMKM lokal sekarang.</p>
            <a href="index.php" style="background-color: #e65100; color: white; text-decoration: none; padding: 12px 25px; border-radius: 5px; font-weight: bold;">Mulai Belanja</a>
        </div>
        <?php
    }
    ?>

    <section id="pembayaran-section" class="checkout-section">
        <h3 style="color: #e65100;">Menu Pembayaran (NATIVE Escrow)</h3>
        <form action="pembelian.php" method="POST">
            <input type="hidden" id="pay_produk_id" name="produk_id">
            <input type="hidden" id="pay_total_bayar" name="total_bayar">

            <div class="form-control" style="background-color: #eee; font-weight: bold; color: #e65100; margin-bottom: 15px;">
                Produk: <span id="tampilan_nama_produk"></span>
            </div>

            <div style="background-color: #f9f9f9; border: 1px solid #ddd; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
                <h4 style="margin-top: 0; color: #333; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Kirim Ke Alamat:</h4>
                <p style="margin: 5px 0;"><strong><?php echo $user_info['nama']; ?></strong></p>
                <p style="margin: 5px 0; font-size: 0.9rem;"><?php echo $user_info['alamat_lengkap']; ?></p>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Metode Pembayaran</label>
                <select class="form-control" required>
                    <option value="">-- Pilih Metode Transaksi --</option>
                    <option value="bank">Transfer Bank (Virtual Account)</option>
                    <option value="ewallet">E-Wallet (QRIS / Dana / OVO)</option>
                </select>
            </div>
            
            <div>
                <button type="submit" name="proses_bayar" class="btn-beli-lagi" style="width: auto; padding: 10px 30px;">Konfirmasi Pembelian</button>
                <button type="button" class="btn-beli-lagi" style="width: auto; background-color: #757575; margin-left: 10px;" onclick="tutupPembayaran()">Batal</button>
            </div>
        </form>
    </section>

</div>

<script>
    // Fungsi JavaScript untuk menampilkan area form Beli Lagi
    function bukaPembayaran(id, nama, harga) {
        document.getElementById('pembayaran-section').style.display = 'block';
        document.getElementById('pay_produk_id').value = id;
        document.getElementById('pay_total_bayar').value = harga;
        document.getElementById('tampilan_nama_produk').innerText = nama + " (Rp " + parseInt(harga).toLocaleString('id-ID') + ")";
        document.getElementById('pembayaran-section').scrollIntoView({ behavior: 'smooth' });
    }

    function tutupPembayaran() {
        document.getElementById('pembayaran-section').style.display = 'none';
    }
</script>

</body>
</html>