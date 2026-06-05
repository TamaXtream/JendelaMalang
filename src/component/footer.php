<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>footer</title>
</head>
<style>
    footer {
      background: #0f0d0a;
      color: #fff;
    }
    .footer-top {
      max-width: 1200px;
      margin: 0 auto;
      padding: 60px 40px 40px;
      display: grid;
      grid-template-columns: 1.8fr 1fr 1fr 1fr;
      gap: 40px;
    }
    .footer-brand .footer-logo {
      font-size: 24px;
      font-weight: 800;
      margin-bottom: 14px;
    }
    .footer-brand .footer-logo span { color: var(--orange); }
    .footer-brand p {
      font-size: 13px;
      color: #9ca3af;
      line-height: 1.8;
      max-width: 260px;
      margin-bottom: 22px;
    }
    .footer-socials {
      display: flex;
      gap: 10px;
    }
    .social-btn {
      width: 36px; height: 36px;
      border-radius: 10px;
      border: 1px solid #1f1f1f;
      background: #161614;
      display: flex; align-items: center; justify-content: center;
      color: #9ca3af;
      font-size: 14px;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.2s;
    }
    .social-btn:hover { border-color: var(--orange); color: var(--orange); background: rgba(255,156,39,0.08); }

    .footer-col h4 {
      font-size: 13px;
      font-weight: 600;
      color: #fff;
      margin-bottom: 18px;
      letter-spacing: 0.3px;
    }
    .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
    .footer-col a {
      font-size: 13px;
      color: #9ca3af;
      text-decoration: none;
      transition: color 0.15s;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .footer-col a:hover { color: var(--orange); }

    .footer-contact p {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      color: #9ca3af;
      margin-bottom: 10px;
    }
    .footer-contact i { color: var(--orange); font-size: 13px; width: 16px; }

    .footer-newsletter {
      margin-top: 14px;
    }
    .footer-newsletter p { font-size: 12.5px; color: #6b7280; margin-bottom: 10px; }
    .newsletter-form {
      display: flex;
      gap: 6px;
    }
    .newsletter-form input {
      flex: 1;
      padding: 8px 12px;
      border-radius: 99px;
      border: 1px solid #1f1f1f;
      background: #161614;
      color: #fff;
      font-family: inherit;
      font-size: 12px;
      outline: none;
      transition: border-color 0.2s;
    }
    .newsletter-form input:focus { border-color: var(--orange); }
    .newsletter-form input::placeholder { color: #4b5563; }
    .newsletter-form button {
      padding: 8px 16px;
      border-radius: 99px;
      border: none;
      background: var(--orange);
      color: #fff;
      font-family: inherit;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
      white-space: nowrap;
    }
    .newsletter-form button:hover { background: var(--orange-dark); }

    .footer-divider { border: none; border-top: 1px solid #1a1a18; }
    .footer-bottom {
      max-width: 1200px;
      margin: 0 auto;
      padding: 18px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
    }
    .footer-bottom p { font-size: 12px; color: #4b5563; }
    .footer-bottom-links { display: flex; gap: 20px; }
    .footer-bottom-links a {
      font-size: 12px;
      color: #4b5563;
      text-decoration: none;
      transition: color 0.2s;
    }
    .footer-bottom-links a:hover { color: var(--orange); }

</style>
<body>
      <footer>
    <div class="footer-top">
      <div class="footer-brand reveal">
        <div class="footer-logo">Jendela<span>Malang</span></div>
        <p>Portal singkat untuk kenal Malang lewat sejarah, budaya, kuliner, dan wisata. Dibuat dengan hati dari Malang.</p>
        <div class="footer-socials">
          <a href="#" class="social-btn"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-facebook"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-twitter"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-youtube"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>

      <div class="footer-col reveal reveal-delay-1">
        <h4>Navigasi</h4>
        <ul>
          <li><a href="../pages/landingPage.php"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Beranda</a></li>
          <li><a href="../pages/sejarah.php"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Sejarah</a></li>
          <li><a href="../pages/kuliner.php"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Kuliner</a></li>
          <li><a href="../pages/budaya.php"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Budaya</a></li>
          <li><a href="../pages/wisata.php"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Wisata</a></li>
          <li><a href="../pages/profilMalang.php"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Peta & Data</a></li>
        </ul>
      </div>

      <div class="footer-col reveal reveal-delay-2">
        <h4>Informasi</h4>
        <ul>
          <li><a href="#"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Tentang Kami</a></li>
          <li><a href="#kritik-saran"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Kritik & Saran</a></li>
          <li><a href="#"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Kebijakan Privasi</a></li>
          <li><a href="#"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> Syarat & Ketentuan</a></li>
          <li><a href="#"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i> FAQ</a></li>
        </ul>
      </div>

      <div class="footer-col reveal reveal-delay-3">
        <h4>Kontak</h4>
        <div class="footer-contact">
          <p><i class="fa-solid fa-envelope"></i> jendelamalang@mail.com</p>
          <p><i class="fa-brands fa-instagram"></i> @jendelamalang</p>
          <p><i class="fa-brands fa-whatsapp"></i> +62 822-3212-2262</p>
          <p><i class="fa-brands fa-facebook"></i> jendelamalang</p>
        </div>
        <div class="footer-newsletter">
          <p>Dapatkan update terbaru:</p>
          <div class="newsletter-form">
            <input type="email" placeholder="Email kamu">
            <button>Ikuti</button>
          </div>
        </div>
      </div>
    </div>

    <hr class="footer-divider">

    <div class="footer-bottom">
      <p>© 2025 JendelaMalang. All rights reserved.</p>
      <div class="footer-bottom-links">
        <a href="#">Privasi</a>
        <a href="#">Syarat</a>
        <a href="#">Cookie</a>
        <a href="#kritik-saran">Hubungi Kami</a>
      </div>
    </div>
  </footer>
</body>
</html>