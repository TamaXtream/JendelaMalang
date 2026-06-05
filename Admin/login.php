<?php
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../src/backend/koneksi.php';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='".mysqli_real_escape_string($conn, $email)."'");
    $data  = mysqli_fetch_assoc($query);
    if ($data) {
        if (password_verify($password, $data['password'])) {
            $_SESSION['id']    = $data['id'];
            $_SESSION['nama']  = $data['nama_lengkap'];
            $_SESSION['level'] = $data['level'];
            if ($data['level'] == 'admin') {
                header("Location: dashboard.php");
                exit;
            } else {
                $error = 'Akun ini tidak memiliki akses administrator.';
            }
        } else {
            $error = 'Password yang kamu masukkan salah.';
        }
    } else {
        $error = 'Email tidak ditemukan. Periksa kembali alamat email-mu.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Jendela Malang</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --orange:       #FF9C27;
      --orange-dark:  #e07d00;
      --orange-light: rgba(255,156,39,0.12);
      --text:         #1a1a1a;
      --muted:        #6b7280;
      --light:        #f8f7f5;
      --white:        #ffffff;
      --card-bg:      #fcfcfa;
      --border:       rgba(0,0,0,0.07);
      --shadow:       0 8px 32px rgba(0,0,0,0.10);
      --radius:       18px;
      --radius-sm:    12px;
      --dark:         #0f0d0a;
    }

    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; 
      font-family:"Poppins",sans-serif;}

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--light);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    /* ── PAGE-IN ANIMATION ── */
    @keyframes fadeUp {
      from { opacity:0; transform:translateY(28px); }
      to   { opacity:1; transform:none; }
    }

    /* ── CARD SHELL ── */
    .card {
      width: 100%;
      max-width: 960px;
      min-height: 560px;
      background: var(--white);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      border: 1px solid var(--border);
      display: grid;
      grid-template-columns: 1.05fr 1fr;
      overflow: hidden;
      animation: fadeUp 0.7s cubic-bezier(.4,0,.2,1) both;
    }

    /* ════════════════════════════════
       LEFT PANEL — dark brand side
    ════════════════════════════════ */
    .panel-left {
      background: var(--dark);
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 44px 48px;
      overflow: hidden;
    }

    /* decorative circles */
    .panel-left::before {
      content: '';
      position: absolute;
      top: -90px; right: -90px;
      width: 340px; height: 340px;
      border-radius: 50%;
      border: 1px solid rgba(255,156,39,0.10);
      pointer-events: none;
    }
    .panel-left::after {
      content: '';
      position: absolute;
      bottom: -70px; left: -70px;
      width: 260px; height: 260px;
      border-radius: 50%;
      border: 1px solid rgba(255,156,39,0.07);
      pointer-events: none;
    }
    .panel-inner { position: relative; z-index: 1; }

    /* logo */
    .logo-row {
      display: flex;
      align-items: center;
      gap: 11px;
      margin-bottom: 52px;
    }
    .logo-icon {
      width: 38px; height: 38px;
      border-radius: 10px;
      background: var(--orange);
      display: flex; align-items: center; justify-content: center;
      color: var(--dark);
      font-size: 16px;
      flex-shrink: 0;
    }
    .logo-wordmark {
      font-size: 30px;
      font-weight: 800;
      color: #fff;
      letter-spacing: -0.3px;
    }
    .logo-wordmark span { color: var(--orange); }

    /* pill label — same as landing */
    .pill-label {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 10.5px;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--orange);
      margin-bottom: 14px;
    }
    .pill-label::before {
      content: '';
      display: block;
      width: 22px; height: 2px;
      background: var(--orange);
      border-radius: 2px;
    }

    .panel-heading {
      font-size: clamp(28px, 2.8vw, 38px);
      font-weight: 800;
      color: #fff;
      line-height: 1.1;
      letter-spacing: -1px;
      margin-bottom: 14px;
    }
    .panel-heading em {
      font-style: italic;
      color: var(--orange);
    }

    .panel-desc {
      font-size: 13px;
      color: rgba(255,255,255,0.45);
      line-height: 1.85;
      max-width: 300px;
      margin-bottom: 40px;
    }

    /* feature chips */
    .chip-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .chip {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 12.5px;
      color: rgba(255,255,255,0.55);
    }
    .chip-dot {
      width: 28px; height: 28px;
      border-radius: 8px;
      background: rgba(255,156,39,0.10);
      border: 1px solid rgba(255,156,39,0.18);
      display: flex; align-items: center; justify-content: center;
      color: var(--orange);
      font-size: 12px;
      flex-shrink: 0;
    }

    /* bottom bar */
    .panel-foot {
      position: relative; z-index:1;
      border-top: 1px solid rgba(255,255,255,0.05);
      padding-top: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .panel-foot span {
      font-size: 11px;
      color: rgba(255,255,255,0.2);
    }
    .panel-foot a {
      font-size: 11px;
      color: rgba(255,255,255,0.2);
      text-decoration: none;
      display: flex; align-items: center; gap: 5px;
      transition: color 0.2s;
    }
    .panel-foot a:hover { color: var(--orange); }

    /* ════════════════════════════════
       RIGHT PANEL — form side
    ════════════════════════════════ */
    .panel-right {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px 52px;
      background: var(--white);
    }

    .form-box { width: 100%; }

    .form-head { margin-bottom: 32px; }
    .form-head h2 {
      font-size: 26px;
      font-weight: 700;
      letter-spacing: -0.4px;
      color: var(--text);
      margin-bottom: 5px;
    }
    .form-head h2 span { color: var(--orange); }
    .form-head p {
      font-size: 13px;
      color: var(--muted);
      line-height: 1.6;
    }

    /* error alert */
    .alert {
      background: #fef2f2;
      color: #b91c1c;
      border: 1px solid #fecaca;
      border-radius: var(--radius-sm);
      padding: 11px 14px;
      font-size: 13px;
      margin-bottom: 20px;
      display: flex;
      align-items: flex-start;
      gap: 9px;
      animation: fadeUp 0.4s ease both;
    }
    .alert i { margin-top: 1px; flex-shrink:0; }

    /* fields — same spec as landing feedback form */
    .fg { margin-bottom: 16px; }
    .fg label {
      display: block;
      font-size: 12.5px;
      font-weight: 500;
      color: var(--text);
      margin-bottom: 6px;
    }
    .fg .input-wrap { position: relative; }
    .fg input {
      width: 100%;
      padding: 11px 14px;
      padding-left: 40px;
      border-radius: var(--radius-sm);
      border: 1.5px solid var(--border);
      background: var(--card-bg);
      font-family: inherit;
      font-size: 13.5px;
      color: var(--text);
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .fg input::placeholder { color: #bbb; }
    .fg input:focus {
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255,156,39,0.12);
    }
    .fg .field-icon {
      position: absolute;
      left: 13px; top: 50%;
      transform: translateY(-50%);
      font-size: 14px;
      color: var(--muted);
      pointer-events: none;
    }
    .fg .pw-btn {
      position: absolute;
      right: 13px; top: 50%;
      transform: translateY(-50%);
      background: none; border: none;
      padding: 0; cursor: pointer;
      color: var(--muted);
      font-size: 14px;
      transition: color 0.15s;
    }
    .fg .pw-btn:hover { color: var(--text); }

    /* divider */
    .sep {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 22px 0;
    }
    .sep-line { flex:1; height:1px; background: var(--border); }
    .sep-txt  { font-size: 11px; color: var(--muted); white-space:nowrap; }

    /* submit — same as landing btn-submit */
    .btn-submit {
      width: 100%;
      padding: 13px;
      border-radius: 99px;
      border: none;
      background: var(--orange);
      color: #fff;
      font-family: inherit;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.25s;
      box-shadow: 0 4px 16px rgba(255,156,39,0.30);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .btn-submit:hover {
      background: var(--orange-dark);
      transform: translateY(-2px);
      box-shadow: 0 6px 24px rgba(255,156,39,0.40);
    }
    .btn-submit:active { transform: scale(0.98); }

    /* note */
    .form-note {
      margin-top: 18px;
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      padding: 11px 14px;
      display: flex;
      gap: 9px;
      align-items: flex-start;
    }
    .form-note i { color: var(--orange); font-size: 12.5px; margin-top: 2px; flex-shrink:0; }
    .form-note p { font-size: 11.5px; color: var(--muted); line-height: 1.65; }

    /* back */
    .form-back {
      text-align: center;
      margin-top: 22px;
    }
    .form-back a {
      font-size: 12.5px;
      color: var(--muted);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: color 0.2s;
    }
    .form-back a:hover { color: var(--orange); }

    /* ── RESPONSIVE ── */
    @media (max-width: 820px) {
      .card { grid-template-columns: 1fr; max-width: 440px; }
      .panel-left {
        padding: 32px 32px 28px;
        min-height: auto;
      }
      .logo-row { margin-bottom: 20px; }
      .panel-heading { font-size: 24px; }
      .panel-desc, .chip-list, .panel-foot { display: none; }
      .panel-right { padding: 36px 32px; }
    }
  </style>
</head>
<body>

<div class="card">

  <!-- ══ LEFT ══ -->
  <div class="panel-left">
    <div class="panel-inner">

      <div class="logo-row">
        
        <div class="logo-wordmark">Jendela<span>Malang</span></div>
      </div>

      <div class="pill-label">Admin Panel</div>
      <h1 class="panel-heading">
        Kelola<br>Konten<br><em>Malang Raya</em>
      </h1>
      <p class="panel-desc">
        Dashboard khusus administrator untuk mengelola konten sejarah, kuliner, budaya, dan wisata di JendelaMalang.
      </p>

      

    </div>

    <div class="panel-foot">
      <span>© <?php echo date('Y'); ?> JendelaMalang</span>
    </div>
  </div>

  <!-- ══ RIGHT ══ -->
  <div class="panel-right">
    <div class="form-box">

      <div class="form-head">
        <h2>Selamat <span>datang</span> kembali</h2>
        <p>Masukkan kredensial administrator untuk melanjutkan.</p>
      </div>

      <?php if (!empty($error)): ?>
      <div class="alert">
        <i class="fa-solid fa-circle-exclamation"></i>
        <?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="">

        <div class="fg">
          <label for="email">Email</label>
          <div class="input-wrap">
            <i class="fa-regular fa-envelope field-icon"></i>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="admin@jendelamalang.id"
              value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
              required
              autocomplete="email">
          </div>
        </div>

        <div class="fg">
          <label for="password">Password</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock field-icon"></i>
            <input
              type="password"
              id="password"
              name="password"
              placeholder="Masukkan password"
              required
              autocomplete="current-password">
            <button type="button" class="pw-btn" id="togglePw" aria-label="Tampilkan password">
              <i class="fa-regular fa-eye" id="pwIcon"></i>
            </button>
          </div>
        </div>

        <div class="sep">
          <div class="sep-line"></div>
          <span class="sep-txt">akses terbatas</span>
          <div class="sep-line"></div>
        </div>

        <button class="btn-submit" type="submit">
          Masuk
        </button>

      </form>

      <div class="form-note">
        <p>Halaman ini hanya untuk administrator berwenang. Setiap percobaan akses tidak sah akan dicatat dan dilaporkan.</p>
      </div>

      <div class="form-back">
        <a href="../src/pages/landingPage.php">
          Kembali ke beranda
        </a>
      </div>

    </div>
  </div>

</div>

<script>
  const btn    = document.getElementById('togglePw');
  const inp    = document.getElementById('password');
  const icon   = document.getElementById('pwIcon');

  btn.addEventListener('click', () => {
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    icon.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
  });
</script>

</body>
</html>