<style>
    /* CSS Khusus Navigasi & Sidebar */
    .top-nav { background-color: #333; color: white; padding: 15px 20px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 9999; }
    .hamburger-btn { font-size: 24px; cursor: pointer; background: none; border: none; color: white; margin-right: 15px; }
    .nav-logo { font-size: 1.2rem; font-weight: bold; letter-spacing: 1px; color: #fff; text-decoration: none; }
    .btn-outline { border: 1px solid white; color: white; text-decoration: none; padding: 5px 15px; border-radius: 4px; font-size: 0.9rem; transition: 0.3s; }
    .btn-outline:hover { background-color: white; color: #333; }
    
    .sidebar { height: 100%; width: 0; position: fixed; z-index: 10000; top: 0; left: 0; background-color: #222; overflow-x: hidden; transition: 0.3s; padding-top: 60px; box-shadow: 2px 0 5px rgba(0,0,0,0.5); }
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
</style>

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
        <a href="pembelian.php" style="color: #ffc107;">🛍️ Pembelian Saya</a>

        <?php if($_SESSION['role'] == 'produsen'): ?>
            <div style="padding: 10px 25px; font-size: 0.8rem; color: #888; margin-top: 10px;">MENU TOKO SAYA</div>
            <a href="etalase.php">🏪 Lihat Etalase Toko</a>
            <a href="tambah_produk.php">📦 Tambah Produk</a>
        <?php endif; ?>
        
        <a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar dari akun NATIVE BITE?');" style="color: #ff8a80; margin-top: 30px; border-top: 1px solid #444; padding-top: 20px;">🚪 Logout</a>
        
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
            <span style="font-weight: bold;">Hai, <?php echo $_SESSION['nama']; ?>!</span>
        <?php else: ?>
            <a href="login.php" class="btn-outline">Login / Daftar</a>
        <?php endif; ?>
    </div>
</div>

<script>
    function bukaSidebar() {
        document.getElementById("sidebarMenu").style.width = "300px";
    }
    function tutupSidebar() {
        document.getElementById("sidebarMenu").style.width = "0";
    }
</script>