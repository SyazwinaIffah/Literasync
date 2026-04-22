<?php
session_start();
// Cek apakah sudah login. Kalau belum, tendang ke login.php
if (!isset($_SESSION['user_aktif'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Literasync - Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f2f5;
    }

    /* NAVBAR */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 50px;
      background: #ffffff;
      border-bottom: 1px solid #ddd;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      font-weight: bold;
      font-size: 24px;
      color: #2e7d32;
    }

    /* LAYOUT UTAMA */
    .container {
      display: grid;
      grid-template-columns: 280px 1fr 300px;
      gap: 20px;
      padding: 20px 50px;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }

    /* PROFILE SIDEBAR */
    .profile {
      text-align: center;
    }

    .profile img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      border: 3px solid #2e7d32;
      margin-bottom: 10px;
    }

    .profile h3 {
      margin: 10px 0 5px 0;
      color: #333;
    }

    /* FEED/KONTEN */
    .post h2 {
      margin-top: 0;
      color: #2e7d32;
    }

    .post-img {
      width: 100%;
      height: 200px;
      background: #ddd;
      border-radius: 8px;
      object-fit: cover;
      margin: 10px 0;
    }

    .btn {
      background: #2e7d32;
      color: white;
      padding: 10px 20px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
    }

    .btn:hover {
      background: #1b5e20;
    }

    .logout-link {
      color: #d32f2f;
      text-decoration: none;
      font-size: 14px;
      margin-top: 15px;
      display: block;
    }
  </style>
</head>

<body>

<div class="navbar">
  <div class="logo">Literasync</div>
  <div>
    <a href="#" class="btn">Tulis Karya</a>
  </div>
</div>

<div class="container">

  <div class="sidebar-left">
    <div class="card profile">
      <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?php echo $_SESSION['user_aktif']; ?>" />
      <h3><?php echo $_SESSION['user_aktif']; ?></h3>
      <p style="color: #666;">Status: Penulis Aktif</p>
      <hr>
      <a href="logout.php" class="logout-link">Keluar dari Akun</a>
    </div>

    <div class="card">
  <h4>Progres Semester Ini 🎯</h4>
  <div class="card" style="text-align: center; border-left: 5px solid #2e7d32;">
    <?php
    // Ambil poin dari database
    $q_user = mysqli_query($conn, "SELECT total_poin FROM users WHERE username='".$_SESSION['user_aktif']."'");
    $d_user = mysqli_fetch_assoc($q_user);
    $poin = $d_user['total_poin'];

    // Logika Nama Rank Puitis
    if($poin <= 50) { 
        $rank = "Tunas Aksara 🌱"; 
        $next = 51 - $poin; 
        $color = "#8bc34a";
    } elseif($poin <= 150) { 
        $rank = "Pena Pemula ✍️"; 
        $next = 151 - $poin; 
        $color = "#4caf50";
    } elseif($poin <= 300) { 
        $rank = "Penjelajah Cerita 🧭"; 
        $next = 301 - $poin; 
        $color = "#2e7d32";
    } else { 
        $rank = "Pujangga Muda 🏛️"; 
        $next = 0; 
        $color = "#1b5e20";
    }
    ?>

    <h5 style="margin: 0; color: #666;">Gelar Kamu:</h5>
    <h3 style="margin: 5px 0; color: <?php echo $color; ?>;"><?php echo $rank; ?></h3>
    
    <div style="background: #e8f5e9; padding: 10px; border-radius: 8px; margin: 10px 0;">
        <span style="font-size: 20px; font-weight: bold; color: #2e7d32;"><?php echo $poin; ?></span>
        <span style="font-size: 12px; color: #666;"> Poin Literasi</span>
    </div>

    <?php if($next > 0): ?>
        <p style="font-size: 11px; color: #888;">Butuh <b><?php echo $next; ?> poin</b> lagi untuk naik level!</p>
    <?php else: ?>
        <p style="font-size: 11px; color: #2e7d32;">🔥 Kamu telah mencapai level tertinggi saat ini!</p>
    <?php endif; ?>
</div>
  <?php
    include 'koneksi.php'; // Pastikan koneksi terpanggil
    
    // Ambil data user yang lagi login
    $user_nama = $_SESSION['user_aktif'];
    $get_user = mysqli_query($conn, "SELECT id FROM users WHERE username='$user_nama'");
    $data_user = mysqli_fetch_assoc($get_user);
    $user_id = $data_user['id'];

    // Hitung buku dari tabel 'books'
    $hitung_buku = mysqli_query($conn, "SELECT * FROM books WHERE user_id='$user_id'");
    $jumlah_selesai = mysqli_num_rows($hitung_buku);
    $target = 7; 
    
    // Hitung persen untuk bar (maksimal 100%)
    $persen = ($jumlah_selesai / $target) * 100;
    if($persen > 100) $persen = 100;
  ?>

  <p style="font-size: 24px; font-weight: bold; color: #2e7d32; margin: 10px 0;">
    <?php echo $jumlah_selesai; ?> / <?php echo $target; ?> Buku
  </p>

  <div style="background: #eee; border-radius: 10px; height: 12px; width: 100%; overflow: hidden;">
    <div style="background: #2e7d32; height: 100%; width: <?php echo $persen; ?>%; transition: 0.5s;"></div>
  </div>

  <p style="font-size: 13px; margin-top: 10px; color: #666;">
    <?php 
      if($jumlah_selesai >= $target) {
        echo "🎉 Target tercapai! Kamu luar biasa!";
      } else {
        echo "Ayo baca " . ($target - $jumlah_selesai) . " buku lagi!";
      }
    ?>
  </p>
  
  <hr>
  <a href="tambah_buku.php" class="btn" style="width: 100%; text-align: center; display: block; box-sizing: border-box;">Lapor Buku Selesai</a>
</div>
<a href="history.php" style="display: block; text-align: center; margin-top: 15px; font-size: 14px; color: #2e7d32; text-decoration: none; font-weight: bold;">
   👁️ Lihat Jurnal Membaca
</a>


    <h3 style="margin: 20px 0 10px 10px; color: #333;">📚 Jurnal Membaca Kamu</h3>
    
    <?php
    // Ambil data buku terbaru dari database
    $query_history = mysqli_query($conn, "SELECT * FROM books WHERE user_id='$user_id' ORDER BY tgl_selesai DESC");
    
    if(mysqli_num_rows($query_history) == 0): ?>
        <div class="card" style="text-align: center; color: #888;">
            <p>Belum ada buku yang tercatat. Yuk, mulai petualangan literasimu!</p>
        </div>
    <?php endif; ?>

    <?php while($row = mysqli_fetch_assoc($query_history)): ?>
        <div class="card post" style="display: flex; gap: 20px; align-items: flex-start;">
            <img src="uploads/<?php echo $row['cover_buku']; ?>" style="width: 120px; height: 170px; border-radius: 8px; object-fit: cover; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            
            <div style="flex: 1;">
                <p style="font-size: 12px; color: #888; margin-bottom: 5px;">Selesai pada: <?php echo date('d M Y', strtotime($row['tgl_selesai'])); ?></p>
                <h3 style="margin: 0 0 10px 0; color: #2e7d32;"><?php echo $row['judul_buku']; ?></h3>
                <p style="color: #444; line-height: 1.5;"><i>"<?php echo $row['review_buku']; ?>"</i></p>
                
                <?php if(!empty($row['link_buku'])): ?>
                    <a href="<?php echo $row['link_buku']; ?>" target="_blank" class="btn" style="background: #eee; color: #2e7d32; padding: 5px 15px; font-size: 13px; margin-top: 10px;">🔗 Baca Digital Book</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
  </div>

    <div class="card post">
      <h3>Cerpen: Cahaya di Ujung Lorong</h3>
      <p style="font-size: 14px; color: #888;">Ditulis oleh: Admin Literasync</p>
      <img src="https://picsum.photos/seed/picsum/600/300" class="post-img">
      <p>Sebuah kisah tentang perjuangan santri dalam mengejar mimpi...</p>
    </div>
  </div>

  <div class="sidebar-right">
    <div class="card">
      <h4>Aktivitas Komunitas</h4>
      <ul style="padding-left: 20px; line-height: 1.8; font-size: 14px;">
        <li>Budi baru saja menerbitkan Puisi.</li>
        <li>Siti memberikan komentar di Cerpenmu.</li>
        <li>Challenge menulis bulan April dimulai!</li>
      </ul>
    </div>
  </div>

</div>

</body>
</html>