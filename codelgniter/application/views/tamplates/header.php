<?php
// Ambil segmen URL untuk menentukan menu aktif
$page = $this->uri->segment(1, 'dashboard'); 
$method = $this->uri->segment(2);

// Logika untuk menentukan apakah grup menu harus terbuka otomatis saat halaman dimuat
$is_accounting_open = ($page == 'jurnalumum' || $page == 'bukubesar' || $page == 'neracasaldo');

// Logika untuk Dropdown Laundry (Tambahan Baru)
$is_laundry_open = ($page == 'web_admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul; ?></title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- CSS Internal (Desain Bersih & Elegan - FINAL) -->
    <style>
        :root {
            --sidebar-base-dark: #36454f; /* Warna Sidebar Utama (Slate Dark) *
            --sidebar-header-bg: rgba(5, 76, 123, 1); /* Warna Header Top/Logo Area */
            --sidebar-active-block: #3498db; /* BIRU CERAH UNTUK BLOK AKTIF (SAMA DENGAN GAMBAR) */
            --sidebar-hover: #405364; /* Latar Hover/Submenu */
            --text-color: #ffffff;
            --submenu-bg: #2e3b46; /* Submenu sedikit gelap dari base */
            --sidebar-width: 220px; /* Lebar Compact */
            --base-padding: 15px; /* Padding Horizontal Dasar */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            display: flex;
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: var(--sidebar-width); 
            height: 100vh;
            background-color: var(--sidebar-base-dark); /* Latar belakang badan Sidebar */
            color: var(--text-color);
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .sidebar-header {
            padding: 30px 15px; 
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background-color: var(--sidebar-header-bg); /* Latar Header Paling Atas */
        }

        .sidebar-header h2 {
            font-size: 18px; 
            font-weight: 600;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .sidebar-header p {
            font-size: 11px;
            opacity: 0.7;
            margin-top: 5px;
        }

        .sidebar-menu {
            padding-top: 5px; 
        }

        /* --- MENU ITEMS --- */
        .sidebar-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 10px var(--base-padding);
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-menu li a:hover {
            background-color: var(--sidebar-hover);
            color: #fff;
            padding-left: calc(var(--base-padding) + 5px); 
        }

        /* ----------------------------------------------------
           GAYA AKTIF (Uniform Bright Blue Background & Padding)
           ---------------------------------------------------- */

        /* KUNCI: Style Default untuk Semua Link Aktif (Latar Belakang Biru Cerah) */
        .sidebar-menu li.active > a,
        .submenu li.active > a {
            /* Latar Belakang Biru Cerah Penuh untuk seragam */
            background-color: var(--sidebar-active-block) !important; 
            border-left-color: var(--sidebar-active-block) !important; 
            font-weight: 600;
            color: var(--text-color) !important; /* Teks Putih */
            padding-left: calc(var(--base-padding) + 5px) !important; /* Padding sama dengan hover */
        }
        
        /* Ikon aktif untuk semua menu */
        .sidebar-menu li.active > a i,
        .submenu li.active > a i {
            color: var(--text-color) !important; /* Ikon Putih */
        }

        /* Submenu saat tidak aktif */
        .submenu li a {
            border-left: none;
            padding-left: calc(var(--base-padding) + 15px); /* Indentasi submenu */
            color: rgba(255, 255, 255, 0.85); 
            background-color: var(--submenu-bg);
        }
        
        /* Submenu Hover */
        .submenu li a:hover {
            background-color: var(--sidebar-base-dark); /* Hover di submenu tetap gelap */
            padding-left: calc(var(--base-padding) + 20px); 
        }

        /* Submenu Aktif (Menghilangkan Garis Kiri yang tidak perlu dan mempertahankan padding) */
        .submenu li.active > a {
             border-left: none !important; 
             padding-left: calc(var(--base-padding) + 15px) !important; /* Padding indentasi */
             background-color: var(--sidebar-active-block) !important; /* Blok Aktif */
             color: var(--text-color) !important;
        }

        /* --- DROPDOWN / ACCORDION STYLE --- */
        .menu-group {
            margin-bottom: 5px;
        }

        .menu-label {
            padding: 10px var(--base-padding); 
            font-size: 11px; 
            font-weight: 600;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5); 
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--sidebar-base-dark); 
            transition: background 0.3s;
            letter-spacing: 0.5px;
        }

        .menu-label:hover {
            background-color: var(--sidebar-hover);
            color: var(--text-color);
        }

        .arrow-icon {
            font-size: 10px;
            transition: transform 0.3s ease;
            opacity: 0.7;
        }

        .menu-label.open .arrow-icon {
            transform: rotate(90deg); 
            opacity: 1;
        }

        /* SUBMENU STYLE */
        .submenu {
            max-height: 0;
            overflow: hidden;
            background-color: var(--submenu-bg);
            transition: max-height 0.3s ease-out;
        }

        .submenu.show {
            max-height: 1000px; 
            transition: max-height 0.5s ease-in;
        }
        
        /* --- MAIN CONTENT WRAPPER --- */
        .main-content {
            margin-left: var(--sidebar-width); 
            width: calc(100% - var(--sidebar-width)); 
            padding: 20px;
        }
        
        .header {
            background: #fff;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .header h1 {
            font-size: 20px; 
            color: #333;
            margin: 0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 30px; 
            height: 30px; 
            background: var(--sidebar-active-block); 
            color: var(--text-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
        }

        /* Notifikasi */
        .notification {
            position: fixed; top: 20px; right: 20px; padding: 15px 20px; color: white; border-radius: 5px; z-index: 9999; box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .notification.success { background-color: #2ecc71; }
        .notification.error { background-color: #e74c3c; }

    </style>
</head>

<body>
    
    <!-- Notifikasi Flash Message -->
    <?php if ($this->session->flashdata('message')): ?>
    <div class="notification success">
        <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('message'); ?>
    </div>
    <script>
        setTimeout(() => { document.querySelector('.notification').style.display = 'none'; }, 5000); 
    </script>
    <?php endif; ?>
    
    <?php if ($this->session->flashdata('error')): ?>
    <div class="notification error">
        <i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?>
    </div>
    <script>
        setTimeout(() => { document.querySelector('.notification').style.display = 'none'; }, 5000);
    </script>
    <?php endif; ?>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <!-- Icon/Logo di atas -->
            <i class="fas fa-chart-line fa-2x" style="margin-bottom: 10px;"></i>
            <h2><?php echo $this->session->userdata('nama_perusahaan') ? $this->session->userdata('nama_perusahaan') : 'My Company'; ?></h2>
            <p>Sistem Akuntansi</p>
        </div>
        
        <div class="sidebar-menu">
            
            <!-- MENU TUNGGAL: DASHBOARD -->
            <ul>
                <li class="<?php echo ($page == 'dashboard') ? 'active' : ''; ?>">
                    <a href="<?php echo base_url('dashboard'); ?>">
                        <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <!-- DROPDOWN BARU: OPERASIONAL LAUNDRY -->
            <div class="menu-group">
                <!-- Label Dropdown -->
                <div class="menu-label <?php echo $is_laundry_open ? 'open' : ''; ?>" onclick="toggleMenu('laundry-submenu', this)">
                    <span>OPERASIONAL LAUNDRY</span>
                    <i class="fas fa-chevron-down arrow-icon"></i> 
                </div>
                
                <!-- Isi Dropdown -->
                <ul id="laundry-submenu" class="submenu <?php echo $is_laundry_open ? 'show' : ''; ?>">
                    <li class="<?php echo ($page == 'web_admin' && $method == '') ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('web_admin'); ?>">
                            <i class="fas fa-tshirt"></i> <span>Pesanan Masuk</span>
                        </a>
                    </li>
                    
                   <li class="<?php echo ($page == 'web_admin' && $method == 'riwayat') ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('web_admin/riwayat'); ?>">
                            <i class="fas fa-history"></i> <span>Riwayat Cucian</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- DROPDOWN: ACCOUNTING SYSTEM -->
            <div class="menu-group">
                <!-- Label Dropdown -->
                <div class="menu-label <?php echo $is_accounting_open ? 'open' : ''; ?>" onclick="toggleMenu('accounting-submenu', this)">
                    <span>ACCOUNTING SYSTEM</span>
                    <i class="fas fa-chevron-down arrow-icon"></i> <!-- Pakai chevron-down -->
                </div>
                
                <!-- Isi Dropdown -->
                <ul id="accounting-submenu" class="submenu <?php echo $is_accounting_open ? 'show' : ''; ?>">
                    <li class="<?php echo ($page == 'jurnalumum' && $method != 'laporan') ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('jurnalumum'); ?>">
                            <i class="fas fa-book"></i> <span>Jurnal Umum</span>
                        </a>
                    </li>

                    <li class="<?php echo ($page == 'bukubesar') ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('bukubesar'); ?>">
                            <i class="fas fa-book-reader"></i> <span>Buku Besar</span>
                        </a>
                    </li>

                    <li class="<?php echo ($page == 'neracasaldo' && ($method == '' || $method == 'index' || $method == 'cetak')) ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('neracasaldo'); ?>">
                            <i class="fas fa-balance-scale-left"></i> <span>Neraca Saldo</span>
                        </a>
                    </li>

                    <li class="<?php echo ($page == 'neracasaldo' && ($method == 'laba_rugi' || $method == 'cetak_laba_rugi')) ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('neracasaldo/laba_rugi'); ?>">
                            <i class="fas fa-hand-holding-usd"></i> <span>Laba Rugi</span>
                        </a>
                    </li>
                    
                    <li class="<?php echo ($page == 'neracasaldo' && ($method == 'perubahan_modal' || $method == 'cetak_perubahan_modal')) ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('neracasaldo/perubahan_modal'); ?>">
                            <i class="fas fa-chart-line"></i> <span>Perubahan Modal</span>
                        </a>
                    </li>

                    <li class="<?php echo ($page == 'neracasaldo' && ($method == 'neraca' || $method == 'cetak_neraca')) ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('neracasaldo/neraca'); ?>">
                            <i class="fas fa-balance-scale"></i> <span>Laporan Neraca</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- MENU TUNGGAL: PENGATURAN -->
            <div class="menu-group">
                <p class="menu-label" style="font-size: 11px; opacity: 0.6; margin-bottom:0; cursor: default;">PENGATURAN</p>
                <ul>
                    <li class="<?php echo ($page == 'users') ? 'active' : ''; ?>">
                        <a href="<?php echo base_url('users'); ?>">
                            <i class="fas fa-users-cog"></i> <span>Manajemen User</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="<?php echo base_url('auth/logout'); ?>">
                            <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </div> 
    
    <!-- KONTEN UTAMA (HEADER ATAS) -->
    <div class="main-content">
        <div class="header">
            <h1><?php echo isset($judul) ? $judul : 'Halaman'; ?></h1>
            <div class="user-info">
                <div class="user-avatar">
                    <?php 
                    $nama = $this->session->userdata('nama_lengkap');
                    echo $nama ? strtoupper(substr($nama, 0, 2)) : 'AD'; 
                    ?>
                </div>
                <span><?php echo $nama ? $nama : 'Admin'; ?></span>
            </div>
        </div>

    <!-- Script Javascript untuk Dropdown -->
    <script>
        function toggleMenu(menuId, labelElement) {
            var submenu = document.getElementById(menuId);
            submenu.classList.toggle('show');
            labelElement.classList.toggle('open');
        }
    </script>