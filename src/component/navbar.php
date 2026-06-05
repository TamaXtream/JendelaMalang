<?php
$user = $_SESSION['user'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Navbar - JendelaMalang</title>

  <!-- FONT AWESOME -->
  <link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"/>

  <!-- GOOGLE FONT -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <style>

    :root {
      --orange: #FF9C27;
      --orange-dark: #e07d00;
      --orange-light: rgba(255,156,39,0.12);
      --text: #1a1a1a;
      --muted: #6b7280;
      --light: #f8f7f5;
      --white: #ffffff;
      --card-bg: #fcfcfa;
      --border: rgba(0,0,0,0.07);
      --shadow: 0 8px 32px rgba(0,0,0,0.10);
      --shadow-hover: 0 20px 48px rgba(0,0,0,0.16);
      --radius: 18px;
      --radius-sm: 12px;
    }

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:"Poppins",sans-serif;
    }

    body{
      background:var(--light);
      min-height:200vh;
    }

    /* =========================
       HEADER
    ========================= */

    header {
      position: sticky;
      top: 0;
      z-index: 100;
      width: 100%;
      height: 64px;

      background: rgba(248,247,245,0.82);

      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);

      border-bottom: 1px solid rgba(0,0,0,0.06);

      transition: all 0.3s ease;
    }

    header.scrolled{
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    }

    .nav-container{
      max-width:1200px;
      margin:0 auto;

      padding:0 28px;

      height:100%;

      display:flex;
      align-items:center;
      gap:20px;
    }

    /* =========================
       LOGO
    ========================= */

    .logo{
      font-size:22px;
      font-weight:800;
      color:var(--text);

      text-decoration:none;

      letter-spacing:-0.5px;

      white-space:nowrap;
    }

    .logo span{
      color:var(--orange);
    }

    /* =========================
       NAV CENTER
    ========================= */

    .nav-center{
      flex:1;
      display:flex;
      justify-content:center;
    }

    .nav-center ul{
      list-style:none;

      display:flex;
      align-items:center;

      gap:6px;
    }

    /* NAV LINK */
    .nav-link{
      position:relative;

      text-decoration:none;

      font-size:13.5px;
      font-weight:500;

      color:var(--muted);

      padding:8px 16px;

      border-radius:999px;

      transition:all .25s ease;

      overflow:hidden;
    }

    /* HOVER */
    .nav-link:hover{
      color:var(--orange);

      background:var(--orange-light);

      transform:translateY(-1px);
    }

    /* UNDERLINE */
    .nav-link::after{
      content:"";

      position:absolute;

      left:50%;
      bottom:5px;

      width:0%;
      height:2px;

      border-radius:999px;

      background:var(--orange);

      transform:translateX(-50%);

      transition:all .3s ease;
    }

    .nav-link:hover::after{
      width:40%;
    }

    /* ACTIVE PAGE */
    .nav-link.active{
      color:var(--orange-dark);

      background:var(--orange-light);

      font-weight:600;

      box-shadow:
      inset 0 0 0 1px rgba(255,156,39,0.15),
      0 4px 12px rgba(255,156,39,0.12);
    }

    .nav-link.active::after{
      width:45%;
    }

    /* =========================
       NAV RIGHT
    ========================= */

    .nav-right{
      display:flex;
      align-items:center;
      gap:10px;
    }

    .nav-search-wrapper{
      display:flex;
      align-items:center;
      gap:6px;

      padding:6px 12px;

      border-radius:999px;

      border:1px solid var(--border);

      background:var(--white);

      transition:all .25s ease;
    }

    .nav-search-wrapper:focus-within{
      border-color:var(--orange);

      box-shadow:0 0 0 4px rgba(255,156,39,0.10);
    }

    .nav-search-wrapper i{
      font-size:12px;
      color:var(--muted);
    }

    .nav-search{
      border:none;
      outline:none;

      background:transparent;

      font-size:12px;

      color:var(--text);

      width:110px;
    }

    .nav-search::placeholder{
      color:#b0b7c3;
    }

    /* =========================
       BUTTONS
    ========================= */

    .btn-login{
      padding:7px 15px;

      border-radius:999px;

      border:1.5px solid var(--border);

      background:transparent;

      font-size:13px;
      font-weight:500;

      color:var(--text);

      cursor:pointer;

      transition:all .25s ease;
    }

    .btn-login:hover{
      border-color:var(--orange);

      color:var(--orange);

      background:var(--orange-light);
    }

    .btn-register{
      padding:8px 18px;

      border:none;

      border-radius:999px;

      background:var(--orange);

      color:#fff;

      font-size:13px;
      font-weight:600;

      cursor:pointer;

      transition:all .25s ease;

      box-shadow:0 2px 10px rgba(255,156,39,0.25);
    }

    .btn-register:hover{
      background:var(--orange-dark);

      transform:translateY(-2px);

      box-shadow:0 6px 18px rgba(255,156,39,0.35);
    }

    /* =========================
       MODAL
    ========================= */

    .modal-backdrop{
      position:fixed;
      inset:0;

      background:rgba(0,0,0,0.5);

      z-index:200;

      display:flex;
      align-items:center;
      justify-content:center;

      opacity:0;
      pointer-events:none;

      transition:opacity .3s ease;

      backdrop-filter:blur(4px);
    }

    .modal-backdrop.open{
      opacity:1;
      pointer-events:all;
    }

    .modal{
      background:var(--white);

      border-radius:var(--radius);

      padding:40px;

      width:100%;
      max-width:420px;

      position:relative;

      transform:scale(.9) translateY(20px);

      transition:transform .3s cubic-bezier(.4,0,.2,1);
    }

    .modal-backdrop.open .modal{
      transform:none;
    }

    .modal-close{
      position:absolute;

      top:16px;
      right:16px;

      width:32px;
      height:32px;

      border-radius:50%;

      border:1px solid var(--border);

      background:transparent;

      display:flex;
      align-items:center;
      justify-content:center;

      cursor:pointer;

      transition:all .2s ease;
    }

    .modal-close:hover{
      background:#fee2e2;
      color:#ef4444;
    }

    .modal-logo{
      font-size:24px;
      font-weight:800;

      text-align:center;

      margin-bottom:8px;
    }

    .modal-logo span{
      color:var(--orange);
    }

    .modal-sub{
      text-align:center;

      color:var(--muted);

      font-size:13px;

      margin-bottom:26px;
    }

    /* TAB */
    .modal-tab{
      display:flex;

      background:var(--light);

      border-radius:999px;

      padding:4px;

      margin-bottom:24px;
    }

    .modal-tab button{
      flex:1;

      padding:9px;

      border:none;

      border-radius:999px;

      background:transparent;

      font-size:13px;
      font-weight:500;

      color:var(--muted);

      cursor:pointer;

      transition:all .2s ease;
    }

    .modal-tab button.active{
      background:#fff;

      color:var(--text);

      box-shadow:0 2px 8px rgba(0,0,0,0.08);
    }

    /* FORM */
    .modal-form{
      display:flex;
      flex-direction:column;
      gap:14px;
    }

    .modal-form input{
      padding:12px 14px;

      border-radius:var(--radius-sm);

      border:1.5px solid var(--border);

      background:var(--light);

      font-size:13px;

      outline:none;

      transition:all .2s ease;
    }

    .modal-form input:focus{
      border-color:var(--orange);

      background:#fff;

      box-shadow:0 0 0 4px rgba(255,156,39,0.10);
    }

    .btn-submit{
      border:none;

      background:var(--orange);

      color:#fff;

      padding:12px;

      border-radius:var(--radius-sm);

      font-size:13px;
      font-weight:600;

      cursor:pointer;

      transition:all .25s ease;
    }

    .btn-submit:hover{
      background:var(--orange-dark);
    }

    /* DIVIDER */
    .modal-divider{
      display:flex;
      align-items:center;
      gap:12px;

      margin:6px 0;

      font-size:12px;

      color:#b7b7b7;
    }

    .modal-divider::before,
    .modal-divider::after{
      content:"";
      flex:1;
      height:1px;
      background:var(--border);
    }

    /* GOOGLE */
    .modal-google{
      width:100%;

      padding:12px;

      border-radius:var(--radius-sm);

      border:1.5px solid var(--border);

      background:#fff;

      display:flex;
      align-items:center;
      justify-content:center;
      gap:8px;

      cursor:pointer;

      transition:all .25s ease;
    }

    .modal-google:hover{
      border-color:#4285F4;

      box-shadow:0 4px 12px rgba(66,133,244,0.15);
    }

    .modal-footer{
      text-align:center;

      font-size:12px;

      color:var(--muted);

      margin-top:14px;
    }

    .modal-footer a{
      color:var(--orange);

      text-decoration:none;

      font-weight:500;
    }

.search-dropdown{
    position:absolute;
    top:55px;
    right:0;
    width:350px;
    background:#fff;
    border-radius:14px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
    overflow:hidden;
    display:none;
    z-index:9999;
}

.search-item{
    display:block;
    padding:14px 16px;
    text-decoration:none;
    color:#222;
    border-bottom:1px solid #eee;
    transition:.2s;
}

.search-item:hover{
    background:#f8f7f5;
}

.search-type{
    font-size:12px;
    color:var(--orange);
    margin-top:4px;
}

.nav-right{
    position:relative;
}

    /* =========================
       RESPONSIVE
    ========================= */

    @media(max-width:900px){

      .nav-center{
        display:none;
      }

      .nav-container{
        justify-content:space-between;
      }

    }

  </style>
</head>
<body>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- HEADER -->
<header id="header">

  <div class="nav-container">

    <!-- LOGO -->
    <a href="../pages/landingPage.php" class="logo">
      Jendela<span>Malang</span>
    </a>

    <!-- NAV -->
    <div class="nav-center">
      <ul>

        <li>
          <a href="http://localhost:8080/PJBL%20smt%202/src/pages/landingPage.php"
          class="<?= ($currentPage == 'landingPage.php') ? 'nav-link active' : 'nav-link' ?>">
          Beranda
          </a>
        </li>

        <li>
          <a href="http://localhost:8080/PJBL%20smt%202/src/pages/sejarah.php"
          class="<?= ($currentPage == 'sejarah.php') ? 'nav-link active' : 'nav-link' ?>">
          Sejarah
          </a>
        </li>

        <li>
          <a href="http://localhost:8080/PJBL%20smt%202/src/pages/kuliner.php"
          class="<?= ($currentPage == 'kuliner.php') ? 'nav-link active' : 'nav-link' ?>">
          Kuliner
          </a>
        </li>

        <li>
          <a href="http://localhost:8080/PJBL%20smt%202/src/pages/budaya.php"
          class="<?= ($currentPage == 'budaya.php') ? 'nav-link active' : 'nav-link' ?>">
          Budaya
          </a>
        </li>

        <li>
          <a href="http://localhost:8080/PJBL%20smt%202/src/pages/wisata.php"
          class="<?= ($currentPage == 'wisata.php') ? 'nav-link active' : 'nav-link' ?>">
          Wisata
          </a>
        </li>

      </ul>
    </div>

    <!-- RIGHT -->
    <div class="nav-right">

    <!-- SEARCH -->
    <div class="nav-search-wrapper">

        <i class="fa-solid fa-magnifying-glass"></i>

        <input
            type="text"
            id="searchInput"
            class="nav-search"
            placeholder="Cari..."
        >

        <div class="search-dropdown" id="searchResult"></div>

    </div>

    <!-- USER STATE -->
    
</div>

  </div>

</header>

<!-- MODAL -->
<div class="modal-backdrop"
id="modalBackdrop"
onclick="handleBackdropClick(event)">

  <div class="modal">

    <button class="modal-close"
    onclick="closeModal()">
      <i class="fa-solid fa-xmark"></i>
    </button>

    <div class="modal-logo">
      <span>Jendela</span>Malang
    </div>

    <p class="modal-sub" id="modalSub">
      Selamat datang kembali!
    </p>

    <!-- TAB -->
    <div class="modal-tab">

      <button id="tabLogin"
      class="active"
      onclick="switchTab('login')">
        Masuk
      </button>

      <button id="tabRegister"
      onclick="switchTab('register')">
        Daftar
      </button>

    </div>

    <!-- LOGIN -->
    <div id="formLogin"
    class="modal-form">
<form 
action="../backend/login.php" 
method="POST"
id="formLogin"
class="modal-form"
>

  <input 
  type="email"
  name="email"
  placeholder="Email"
  required>

  <input 
  type="password"
  name="password"
  placeholder="Password"
  required>

  <div style="text-align:right;margin-top:-6px;">
    <a href="#"
    style="font-size:12px;color:var(--orange);text-decoration:none;">
      Lupa password?
    </a>
  </div>

  <button class="btn-submit" type="submit">
    <i class="fa-solid fa-arrow-right-to-bracket"></i>
    Masuk
  </button>

  <div class="modal-divider">
    atau
  </div>

  <button type="button" class="modal-google">
    <i class="fa-brands fa-google"></i>
    Lanjutkan dengan Google
  </button>

</form>
    </div>

    <!-- REGISTER -->
    <div id="formRegister"
    class="modal-form"
    style="display:none;">

<form 
action="../backend/register.php"
method="POST"
id="formRegister"
class="modal-form"
>

  <input 
  type="text"
  name="nama"
  placeholder="Nama lengkap"
  required>

  <input 
  type="email"
  name="email"
  placeholder="Email"
  required>

  <input 
  type="password"
  name="password"
  placeholder="Password"
  required>

  <input 
  type="password"
  name="confirm"
  placeholder="Ulangi password"
  required>

  <button class="btn-submit" type="submit">
    <i class="fa-solid fa-user-plus"></i>
    Buat Akun
  </button>

  <div class="modal-divider">
    atau
  </div>

  <button type="button" class="modal-google">
    <i class="fa-brands fa-google"></i>
    Daftar dengan Google
  </button>

</form>
    </div>

  </div>

</div>

<script>

  /* =========================
     HEADER SCROLL
  ========================= */

  const header = document.getElementById('header');

  window.addEventListener('scroll', () => {

    if(window.scrollY > 10){
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }

  });

  /* =========================
     MODAL
  ========================= */

  function openModal(tab = 'login') {

    document
    .getElementById('modalBackdrop')
    .classList.add('open');

    document.body.style.overflow = 'hidden';

    switchTab(tab);

  }

  function closeModal(){

    document
    .getElementById('modalBackdrop')
    .classList.remove('open');

    document.body.style.overflow = '';

  }

  function handleBackdropClick(e){

    if(e.target === document.getElementById('modalBackdrop')){
      closeModal();
    }

  }

  function switchTab(tab){

    const isLogin = tab === 'login';

    document
    .getElementById('tabLogin')
    .classList.toggle('active', isLogin);

    document
    .getElementById('tabRegister')
    .classList.toggle('active', !isLogin);

    document
    .getElementById('formLogin')
    .style.display = isLogin ? 'flex' : 'none';

    document
    .getElementById('formRegister')
    .style.display = isLogin ? 'none' : 'flex';

    document
    .getElementById('modalSub')
    .textContent = isLogin
    ? 'Selamat datang kembali!'
    : 'Bergabunglah dengan JendelaMalang';

    document
    .getElementById('modalFooter')
    .innerHTML = isLogin
    ? `Belum punya akun?
      <a href="#" onclick="switchTab('register')">
      Daftar sekarang
      </a>`
    : `Sudah punya akun?
      <a href="#" onclick="switchTab('login')">
      Masuk di sini
      </a>`;

  }

  // ESC CLOSE
  document.addEventListener('keydown', e => {

    if(e.key === 'Escape'){
      closeModal();
    }

  });

const input = document.getElementById('searchInput');
const result = document.getElementById('searchResult');

input.addEventListener('keyup', async () => {
    const keyword = input.value.trim();

    if (keyword.length < 2) {
        result.style.display = 'none';
        result.innerHTML = '';
        return;
    }

    try {
        const response = await fetch(
            `http://localhost:8080/PJBL%20smt%202/src/backend/live_search.php?q=${encodeURIComponent(keyword)}`
        );

        const data = await response.json();

        if (!Array.isArray(data) || data.length === 0) {
            result.innerHTML = `<div class="search-item">Tidak ada hasil ditemukan</div>`;
            result.style.display = 'block';
            return;
        }

        const html = data.map(item => {

            let link = '#';

            if (item.tipe === 'wisata') {
                link = `/PJBL%20smt%202/src/pages/detail%20pages/detail_wisata.php?slug=${item.slug}`;
            } 
            else if (item.tipe === 'budaya') {
                link = `/PJBL%20smt%202/src/pages/detail%20pages/detail_budaya.php?id=${item.slug}`;
            } 
            else if (item.tipe === 'kuliner_makanan') {
                link = `/PJBL%20smt%202/src/pages/detail%20pages/detail_kuliner.php?id=${item.slug}`;
            } 
            else if (item.tipe === 'kuliner_tempat') {
                link = `/PJBL%20smt%202/src/pages/kuliner.php`;
            } 
            else if (item.tipe === 'sejarah') {
                link = `/PJBL%20smt%202/src/pages/sejarah.php`;
            }

            return `
                <a href="${link}" class="search-item">
                    <div>${item.nama}</div>
                    <div class="search-type">${item.tipe.replace('_',' ')}</div>
                </a>
            `;
        }).join('');

        result.innerHTML = html;
        result.style.display = 'block';

    } catch (err) {
        console.error(err);
        result.innerHTML = `<div class="search-item">Terjadi error</div>`;
        result.style.display = 'block';
    }
});
document.addEventListener('click', function(e){

    if(
        !input.contains(e.target) &&
        !result.contains(e.target)
    ){
        result.style.display = 'none';
    }

});

</script>

</body>
</html>