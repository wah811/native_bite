<?php
session_start();
include 'koneksi.php';

// Menangkap keyword pencarian jika ada
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// MENGAMBIL DATA LENGKAP PEMBELI JIKA SUDAH LOGIN
$user_info = null;
if(isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    $query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$u_id'");
    $user_info = mysqli_fetch_assoc($query_user);
}

// Menangkap data untuk simulasi pembayaran jika tombol "Bayar" ditekan
$notifikasi_pembayaran = "";
if (isset($_POST['proses_bayar'])) {
    // Keamanan: Pastikan hanya yang sudah login yang bisa bayar
    if(isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $produk_id = $_POST['produk_id'];
        $total_bayar = $_POST['total_bayar'];

        $sql_order = "INSERT INTO orders (user_id, produk_id, total_bayar, status_pengiriman, status_dana) 
                      VALUES ('$user_id', '$produk_id', '$total_bayar', 'DIPROSES', 'DITAHAN')";
        
    if (mysqli_query($conn, $sql_order)) {
            $notifikasi_pembayaran = "<div class='alert success'>
                <strong>Pembayaran Berhasil!</strong><br>
                Terima kasih <strong>" . $user_info['nama'] . "</strong>, pesanan akan segera dikirim ke alamat Anda.<br> 
                Dana Anda aman di <strong>Sistem Escrow NATIVE BITE</strong>.
            </div>";
        } else {
            $notifikasi_pembayaran = "<div class='alert error'>Gagal memproses pembayaran.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NATIVE BITE - Platform E-Commerce Kuliner Nusantara</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { margin: 0; padding: 0; background-color: #fcfcfc; color: #333; }
        header { background-color: #e65100; color: white; padding: 40px 20px; text-align: center; }
        header h1 { margin: 0; font-size: 2.5rem; }
        header p { margin: 10px 0 0 0; font-size: 1.1rem; opacity: 0.9; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        /* Bagian Tentang / Beranda Penjelasan */
        .tentang-section { background: white; border: 1px solid #e0e0e0; padding: 30px; border-radius: 10px; margin-bottom: 40px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .tentang-section h2 { color: #e65100; margin-top: 0; }
        .fitur-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
        .fitur-box { background: #fff8e1; padding: 15px; border-radius: 8px; border-left: 4px solid #ffb300; padding: 15px; }
        .fitur-box h4 { margin: 0 0 8px 0; color: #b78103; }
        .fitur-box p { margin: 0; font-size: 0.9rem; color: #555; }

        /* Fitur Search */
        .search-container { margin-bottom: 30px; text-align: center; }
        .search-form { display: inline-flex; width: 100%; max-width: 600px; }
        .search-input { flex-grow: 1; padding: 12px 20px; border: 2px solid #e0e0e0; border-right: none; border-radius: 25px 0 0 25px; font-size: 1rem; outline: none; transition: 0.3s; }
        .search-input:focus { border-color: #e65100; }
        .search-btn { background-color: #e65100; color: white; border: none; padding: 0 25px; border-radius: 0 25px 25px 0; font-size: 1rem; cursor: pointer; transition: 0.3s; }
        .search-btn:hover { background-color: #bf4300; }

        /* Katalog Produk */
        .katalog-title { color: #333; border-bottom: 2px solid #e65100; display: inline-block; padding-bottom: 5px; margin-bottom: 25px; }
        .produk-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .produk-card { background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; }
        .produk-header { display: flex; justify-content: space-between; align-items: flex-start; }
        .produk-title { font-size: 1.2rem; margin: 0 0 5px 0; color: #111; }
        .badge-verified { background-color: #e8f5e9; color: #2e7d32; padding: 3px 8px; font-size: 0.75rem; font-weight: bold; border-radius: 4px; border: 1px solid #c8e6c9; white-space: nowrap; }
        .asal-daerah { font-size: 0.85rem; color: #757575; margin-bottom: 15px; }
        .storytelling { background-color: #fff5f5; border-left: 4px solid #ff8a80; padding: 12px; font-style: italic; font-size: 0.9rem; color: #424242; border-radius: 0 8px 8px 0; margin-bottom: 15px; }
        .produk-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; }
        .harga { font-size: 1.3rem; font-weight: bold; color: #e65100; margin: 0; }
        .beli-btn { background-color: #e65100; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .beli-btn:hover { background-color: #bf4300; }

        /* Navigasi Atas & Hamburger */
        .top-nav { background-color: #333; color: white; padding: 15px 20px; display: flex; align-items: center; justify-content: space-between;}
        .hamburger-btn { font-size: 24px; cursor: pointer; background: none; border: none; color: white; margin-right: 15px; }
        .hamburger-btn:hover { color: #e65100; }
        .nav-logo { font-size: 1.2rem; font-weight: bold; letter-spacing: 1px; color: #fff; text-decoration: none; }
        
/* 2. SIDEBAR MENU (OFF-CANVAS) */
        .sidebar { height: 100%; width: 0; position: fixed; z-index: 1000; top: 0; left: 0; background-color: #222; overflow-x: hidden; transition: 0.3s; padding-top: 60px; box-shadow: 2px 0 5px rgba(0,0,0,0.5); }
        .sidebar a { padding: 12px 25px; text-decoration: none; font-size: 1.1rem; color: #ccc; display: block; transition: 0.3s; }
        .sidebar a:hover { color: #fff; background-color: #e65100; }
        .sidebar .closebtn { position: absolute; top: 0; right: 20px; font-size: 36px; margin-left: 50px; background: none; padding: 10px; }
        .sidebar .closebtn:hover { background: none; color: #ff5252; }
        
        .profile-info { padding: 0 25px 20px 25px; border-bottom: 1px solid #444; margin-bottom: 15px; }
        .profile-info h3 { margin: 0 0 5px 0; color: #ffb300; font-size: 1.3rem; }
        .profile-info p { margin: 0; font-size: 0.9rem; color: #aaa; }
        .badge-role { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; margin-top: 5px; }
        .role-penjual { background-color: #e8f5e9; color: #2e7d32; }
        .role-pembeli { background-color: #e3f2fd; color: #1565c0; }
        

        /* Menu Pembayaran / Checkout Section */
        .checkout-section { background: #ffffff; border: 2px solid #e65100; padding: 30px; border-radius: 10px; margin-top: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: none; }
        .checkout-section h3 { margin-top: 0; color: #e65100; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem; }
        .escrow-info { background-color: #e3f2fd; border-left: 4px solid #2196f3; padding: 15px; border-radius: 4px; font-size: 0.85rem; color: #0d47a1; margin-bottom: 20px; }
        
        /* Notifikasi */
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; font-size: 1rem; }
        .alert.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

    <div id="sidebarMenu" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="tutupSidebar()">&times;</a>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="profile-info">
                <h3><?php echo $_SESSION['nama']; ?></h3>
                <?php if($_SESSION['role'] == 'produsen'): ?>
                    <span class="badge-role role-penjual">Status: Penjual (UMKM)</span>
                <?php else: ?>
                    <span class="badge-role role-pembeli">Status: Pembeli</span>
                <?php endif; ?>
            </div>
            
            <a href="index.php">🏠 Beranda</a>
            <a href="#" style="color: #ffc107;">🛒 Keranjang Kuning</a>

            <?php if($_SESSION['role'] == 'produsen'): ?>
                <div style="padding: 10px 25px; font-size: 0.8rem; color: #888; margin-top: 10px;">MENU TOKO SAYA</div>
                <a href="etalase.php">🏪 Lihat Etalase Toko</a>
                <a href="tambah_produk.php">📦 Kelola Produk (Tambah)</a>
            <?php endif; ?>
            
            <a href="logout.php" style="color: #ff8a80; margin-top: 30px; border-top: 1px solid #444; padding-top: 20px;">🚪 Logout</a>
            
        <?php else: ?>
            <div class="profile-info">
                <h3>Tamu Pengunjung</h3>
                <p>Silakan masuk untuk berbelanja</p>
            </div>
            <a href="index.php">🏠 Beranda</a>
            <a href="login.php">🔑 Login</a>
            <a href="register.php">📝 Daftar Akun Baru</a>
        <?php endif; ?>
    </div>

    <div class="top-nav">
        <div style="display: flex; align-items: center;">
            <button class="hamburger-btn" onclick="bukaSidebar()">☰</button>
            <a href="index.php" class="nav-logo">NATIVE BITE</a>
        </div>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <span style="font-size: 0.9rem;">Hai, <?php echo $_SESSION['nama']; ?>!</span>
            <?php else: ?>
                <a href="login.php" style="color: white; text-decoration: none; font-size: 0.9rem; border: 1px solid white; padding: 5px 10px; border-radius: 4px;">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <header>
        <h1>NATIVE BITE</h1>
        <p>Platform E-Commerce Makanan & Minuman Khas Daerah Indonesia</p>
    </header>

    <div class="container">
        
        <?php echo $notifikasi_pembayaran; ?>

        <section class="tentang-section">
            <h2>Tentang NATIVE BITE</h2>
            <p>
                 NATIVE BITE hadir sebagai platform khusus yang mengurasi, mempromosikan, dan mempermudah penjualan produk makanan serta minuman khas daerah dari seluruh penjuru Nusantara.  Kami berkomitmen menghubungkan produsen kuliner lokal autentik dengan konsumen modern yang merindukan cita rasa asli kampung halaman.  Dengan ekosistem yang transparan dan aman, kami menjaga kelestarian warisan kuliner bangsa.
            </p>
            <div class="fitur-grid">
                <div class="fitur-box">
                    <h4>✓ Kurasi Ketat</h4>
                     <p>Setiap produk divalidasi keaslian resep dan asal daerahnya melalui sistem Sertifikasi NATIVE.</p>
                </div>
                <div class="fitur-box">
                    <h4>📖 Storytelling Budaya</h4>
                     <p>Menyajikan narasi mendalam seputar sejarah resep, generasi pembuat, dan nilai budaya di balik produk.</p>
                </div>
                <div class="fitur-box">
                    <h4>🔒 Sistem Escrow</h4>
                     <p>Dana pembeli dijamin aman di rekening bersama dan baru diteruskan ketika kuliner telah tiba dengan selamat.</p>
                </div>
            </div>
        </section>

        <section class="search-container">
            <form action="index.php" method="GET" class="search-form">
                <input type="text" name="search" class="search-input" placeholder="Cari kuliner khas daerah, nama produk, atau provinsi..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="search-btn">Cari</button>
            </form>
            <?php if (!empty($search)): ?>
                <p style="margin-top: 15px; color: #666;">Menampilkan hasil pencarian untuk: <strong>"<?php echo htmlspecialchars($search); ?>"</strong> | <a href="index.php" style="color: #e65100;">Reset</a></p>
            <?php endif; ?>
        </section>

        <section>
            <h3 class="katalog-title">Katalog Kuliner Nusantara</h3>
            <div class="produk-grid">
                <?php
                // Query mengambil data dari database berdasarkan keyword search jika dimasukkan pengguna
                $sql = "SELECT p.*, pr.nama_toko, pr.asal_provinsi, pr.cerita_sejarah 
                        FROM produk_kuliner p
                        JOIN produsen_profiles pr ON p.produsen_id = pr.id 
                        WHERE p.is_native_verified = true";

                if (!empty($search)) {
                    $sql .= " AND (p.nama_produk LIKE '%$search%' OR pr.asal_provinsi LIKE '%$search%' OR p.kategori LIKE '%$search%')";
                }

                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="produk-card">
                            <div>
                                <div class="produk-header">
                                    <h4 class="produk-title"><?php echo $row['nama_produk']; ?></h4>
                                    <span class="badge-verified">✓ NATIVE Verified</span>
                                </div>
                                <div class="asal-daerah">📍 Olahan Khas <?php echo $row['asal_provinsi']; ?> (Oleh: <?php echo $row['nama_toko']; ?>)</div>
                                
                                <div class="storytelling">
                                    "<?php echo $row['cerita_sejarah']; ?>"
                                </div>
                            </div>
                            
                            <div class="produk-footer">
                                <p class="harga">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                                <button class="beli-btn" onclick="bukaPembayaran('<?php echo $row['id']; ?>', '<?php echo $row['nama_produk']; ?>', '<?php echo $row['harga']; ?>')">Beli Sekarang</button>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p style='grid-column: 1/-1; text-align: center; color: #999; padding: 40px;'>Produk kuliner yang Anda cari tidak ditemukan.</p>";
                }
                ?>
            </div>
        </section>

        <section id="pembayaran-section" class="checkout-section">
            <h3>Menu Pembayaran Aman (NATIVE Escrow)</h3>
            <div class="escrow-info">
                 <strong>Informasi Sistem Escrow:</strong> Dana yang Anda bayarkan akan diamankan oleh pihak NATIVE BITE terlebih dahulu.  Produsen baru akan menerima dana setelah barang terkirim menggunakan sistem logistik terintegrasi dan dikonfirmasi sampai di tangan Anda.
            </div>
            
            <form action="index.php" method="POST">
                <input type="hidden" id="pay_produk_id" name="produk_id">
                <input type="hidden" id="pay_total_bayar" name="total_bayar">

                <div class="form-group">
                    <label>Produk yang Dipilih</label>
                    <input type="text" id="tampilan_nama_produk" class="form-control" readonly style="background-color: #eee;">
                </div>
                <?php if($user_info): ?>
                <div style="background-color: #f9f9f9; border: 1px solid #ddd; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
                    <h4 style="margin-top: 0; color: #333; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Informasi Pengiriman</h4>
                    <p style="margin: 5px 0;"><strong>Nama Pembeli:</strong> <?php echo $user_info['nama']; ?></p>
                    <p style="margin: 5px 0;"><strong>Email:</strong> <?php echo $user_info['email']; ?></p>
                    <p style="margin: 5px 0;"><strong>Alamat Lengkap:</strong> <?php echo $user_info['alamat_lengkap']; ?></p>
                    <small style="color: #d84315;">*Pastikan alamat Anda sudah benar sebelum mengonfirmasi pembayaran.</small>
                </div>
                <?php endif; ?>
                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select class="form-control" required>
                        <option value="">-- Pilih Metode Transaksi Gateway --</option>
                        <option value="bank">Transfer Bank (Virtual Account Otomatis)</option>
                        <option value="ewallet">E-Wallet (QRIS / Dana / OVO)</option>
                    </select>
                </div>
                
                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <button type="submit" name="proses_bayar" class="beli-btn" style="padding: 12px 30px;">Konfirmasi & Bayar</button>
                    <button type="button" class="beli-btn" style="background-color: #757575; padding: 12px 20px;" onclick="tutupPembayaran()">Batal</button>
                </div>
            </form>
        </section>

    </div>

    <script>
        // Fungsi interaktif untuk mengisi form pembayaran dan menampilkannya di bagian bawah halaman
        function bukaPembayaran(id, nama, harga) {
            document.getElementById('pembayaran-section').style.display = 'block';
            document.getElementById('pay_produk_id').value = id;
            document.getElementById('pay_total_bayar').value = harga;
            document.getElementById('tampilan_nama_produk').value = nama;
            
            // Format Rupiah untuk tampilan visual form
            var formattedHarga = "Rp " + parseInt(harga).toLocaleString('id-ID');
            document.getElementById('tampilan_harga_produk').value = formattedHarga;
            
            // Scroll otomatis ke section form pembayaran
            document.getElementById('pembayaran-section').scrollIntoView({ behavior: 'smooth' });
        }

        function tutupPembayaran() {
            document.getElementById('pembayaran-section').style.display = 'none';
        }
        function bukaSidebar() {
            document.getElementById("sidebarMenu").style.width = "300px";
        }

        // Fungsi untuk menggeser sidebar keluar (lebar jadi 0)
        function tutupSidebar() {
            document.getElementById("sidebarMenu").style.width = "0";
        }
    </script>
</body>
</html>