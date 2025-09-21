<?php
session_start();
include "backend/config.php"; // koneksi DB

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// ==== HANDLE REGISTER ====
if ($page=="register_action" && $_SERVER["REQUEST_METHOD"]=="POST") {
    $email=$_POST['email'];
    $password=password_hash($_POST['password'], PASSWORD_DEFAULT);
    $q="INSERT INTO users (email,password) VALUES ('$email','$password')";
    if(mysqli_query($conn,$q)) {
        header("Location: index.php?page=login&success=1"); exit();
    } else {
        $error="Email sudah terdaftar!";
        $page="register";
    }
}

// ==== HANDLE LOGIN ====
if ($page=="login_action" && $_SERVER["REQUEST_METHOD"]=="POST") {
    $email=$_POST['email'];
    $password=$_POST['password'];
    $res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if($row=mysqli_fetch_assoc($res)) {
        if(password_verify($password,$row['password'])) {
            $_SESSION['user_id']=$row['id'];
            $_SESSION['email']=$row['email'];
            header("Location: index.php?page=dashboard"); exit();
        } else $error="Password salah!";
    } else $error="Email tidak ditemukan!";
    $page="login";
}

// ==== HANDLE LOGOUT ====
if ($page=="logout") {
    session_destroy();
    header("Location: index.php?page=login"); exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NamaBrand - Streaming</title>
<style>
/* ===== CSS dari style.css + tambahan ===== */
body {margin:0;font-family:Arial, sans-serif;background:#000;color:#fff;}
a{text-decoration:none;color:#fff}
.hero-section{position:relative;height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;color:#fff;}
.background-video video{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:-1;}
.overlay{position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:-1;}
.navbar{position:absolute;top:20px;left:0;width:100%;display:flex;justify-content:space-between;padding:0 40px;}
.logo{font-size:24px;font-weight:bold;}
.btn-login,.btn-primary{background:#e50914;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;color:#fff;font-weight:bold;}
.btn-login:hover,.btn-primary:hover{background:#f6121d;box-shadow:0 0 15px rgba(229,9,20,0.7);}
.cta-form input{padding:10px;width:250px;border:none;border-radius:4px;margin-right:10px;}
.features-section{padding:50px;background:#111;}
.feature-item{display:flex;align-items:center;justify-content:center;margin-bottom:40px;}
.feature-item img{width:300px;margin:20px;}
.feature-text{max-width:400px;}
.faq-section{padding:50px;background:#000;}
.faq-item{margin:10px 0;}
.faq-question{width:100%;padding:15px;background:#222;color:#fff;border:none;text-align:left;cursor:pointer;}
.faq-answer{display:none;padding:15px;background:#333;}
.faq-item.active .faq-answer{display:block;}
footer{padding:30px;background:#111;text-align:center;}
.auth-container,.dashboard,.watch-container{max-width:400px;margin:80px auto;background:#111;padding:30px;border-radius:8px;text-align:center;}
.auth-container input{width:100%;padding:12px;margin:10px 0;border:none;border-radius:4px;}
.movies a{display:block;padding:10px;margin:5px 0;background:#222;border-radius:6px;}
.movies a:hover{background:#333;}
</style>
</head>
<body>

<?php if($page=="home"): ?>
  <!-- LANDING PAGE -->
  <header class="hero-section">
    <div class="background-video">
      <video autoplay muted loop playsinline>
        <source src="videos/background.mp4" type="video/mp4">
      </video>
    </div>
    <div class="overlay"></div>
    <div class="hero-content">
      <nav class="navbar">
        <a href="#" class="logo">NamaBrand</a>
        <a href="index.php?page=login" class="btn-login">Masuk</a>
      </nav>
      <div class="main-cta">
        <h1>Judul Utama yang Menarik</h1>
        <h2>Tonton di mana saja. Batalkan kapan saja.</h2>
        <p>Siap menonton? Daftar sekarang.</p>
        <form class="cta-form" action="index.php">
          <input type="hidden" name="page" value="register">
          <input type="email" placeholder="Alamat email" required>
          <button type="submit" class="btn-primary">Mulai Coba Gratis ></button>
        </form>
      </div>
    </div>
  </header>
  <section class="features-section">
    <div class="feature-item">
      <img src="assets/fitur1.png"><div class="feature-text"><h2>Nikmati di TV Anda.</h2><p>Tonton di Smart TV, PlayStation, dll.</p></div>
    </div>
    <div class="feature-item reverse-layout">
      <div class="feature-text"><h2>Tonton di mana saja.</h2><p>Streaming di HP, tablet, laptop, dan TV.</p></div>
      <img src="assets/fitur2.png">
    </div>
  </section>
  <section class="faq-section">
    <h2>Pertanyaan Umum</h2>
    <div class="faq-item"><button class="faq-question">Apa itu NamaBrand?</button><div class="faq-answer"><p>Layanan streaming film.</p></div></div>
    <div class="faq-item"><button class="faq-question">Berapa biaya?</button><div class="faq-answer"><p>Mulai Rp49.000/bulan.</p></div></div>
  </section>
  <footer><p>Ada pertanyaan? Hubungi 000-000-0000</p></footer>

<?php elseif($page=="login"): ?>
  <!-- LOGIN -->
  <div class="auth-container">
    <h2>Login</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <?php if(isset($_GET['success'])) echo "<p style='color:green'>Daftar berhasil, silakan login!</p>"; ?>
    <form method="POST" action="index.php?page=login_action">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn-primary">Login</button>
    </form>
    <p>Belum punya akun? <a href="index.php?page=register">Daftar</a></p>
  </div>

<?php elseif($page=="register"): ?>
  <!-- REGISTER -->
  <div class="auth-container">
    <h2>Daftar Akun</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST" action="index.php?page=register_action">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn-primary">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="index.php?page=login">Login</a></p>
  </div>

<?php elseif($page=="dashboard"): ?>
  <!-- DASHBOARD -->
  <?php if(!isset($_SESSION['user_id'])){header("Location: index.php?page=login");exit();} ?>
  <div class="dashboard">
    <h2>Halo, <?php echo $_SESSION['email']; ?> 🎉</h2>
    <p>Pilih film:</p>
    <div class="movies">
      <a href="index.php?page=watch&video=video1.mp4">Film 1</a>
      <a href="index.php?page=watch&video=video2.mp4">Film 2</a>
    </div>
    <a href="index.php?page=logout" class="btn-login">Logout</a>
  </div>

<?php elseif($page=="watch"): ?>
  <!-- WATCH -->
  <?php if(!isset($_SESSION['user_id'])){header("Location: index.php?page=login");exit();} ?>
  <div class="watch-container">
    <h2>Menonton: <?php echo $_GET['video']; ?></h2>
    <video controls autoplay width="800">
      <source src="videos/<?php echo $_GET['video']; ?>" type="video/mp4">
    </video><br><br>
    <a href="index.php?page=dashboard" class="btn-login">Kembali</a>
  </div>
<?php endif; ?>

<script>
// FAQ toggle
document.querySelectorAll('.faq-question').forEach(q=>{
  q.addEventListener('click',()=>{
    const parent=q.parentElement;
    document.querySelectorAll('.faq-item').forEach(i=>{if(i!==parent)i.classList.remove('active')});
    parent.classList.toggle('active');
  });
});
</script>
</body>
</html>