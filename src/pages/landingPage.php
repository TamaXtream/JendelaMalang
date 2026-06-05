<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JendelaMalang — Kenal Malang Lebih Dekat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
 
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    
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

    * { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior: smooth; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--light);
      color: var(--text);
      overflow-x: hidden;
    }

    /* ─── SCROLL REVEAL ─── */
    .reveal {
      opacity: 0;
      transform: translateY(36px);
      transition: opacity 0.7s cubic-bezier(.4,0,.2,1), transform 0.7s cubic-bezier(.4,0,.2,1);
    }
    .reveal.visible { opacity: 1; transform: none; }
    .reveal-delay-1 { transition-delay: 0.1s; }
    .reveal-delay-2 { transition-delay: 0.2s; }
    .reveal-delay-3 { transition-delay: 0.3s; }
    .reveal-delay-4 { transition-delay: 0.4s; }
    
    /* ─── HERO ─── */
    .hero {
      position: relative;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      background: url('../assets/heroMalang.png') center/cover no-repeat;
      overflow: hidden;
    }
    .hero-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(to bottom, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.3) 60%, rgba(15,10,5,0.75) 100%);
    }
    .hero-particles {
      position: absolute; inset: 0;
      background-image:
        radial-gradient(circle at 20% 30%, rgba(255,156,39,0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(255,156,39,0.06) 0%, transparent 50%);
      animation: shimmer 8s ease-in-out infinite alternate;
    }
    @keyframes shimmer {
      from { opacity: 0.6; }
      to { opacity: 1; }
    }

    .hero-ctn {
      position: relative;
      z-index: 2;
      padding: 0 24px;
      animation: heroFadeIn 1.2s cubic-bezier(.4,0,.2,1) both;
    }
    @keyframes heroFadeIn {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: none; }
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255,156,39,0.18);
      border: 1px solid rgba(255,156,39,0.35);
      color: #ffc96a;
      font-size: 12px;
      font-weight: 500;
      padding: 5px 14px;
      border-radius: 99px;
      margin-bottom: 24px;
      backdrop-filter: blur(8px);
      animation: heroFadeIn 1s 0.2s both;
    }
    .hero-badge i { font-size: 10px; }

    .hero h1 {
    
      font-size: clamp(52px, 8vw, 96px);
      font-weight: 800;
      color: #fff;
      line-height: 1.0;
      letter-spacing: -2px;
      animation: heroFadeIn 1s 0.3s both;
    }
    .hero h1 span { color: var(--orange); }

    .hero-sub {
      margin-top: 20px;
      font-size: 15px;
      font-weight: 400;
      color: rgba(255,255,255,0.78);
      max-width: 560px;
      margin-left: auto;
      margin-right: auto;
      line-height: 1.7;
      animation: heroFadeIn 1s 0.45s both;
    }

    .hero-actions {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      margin-top: 32px;
      animation: heroFadeIn 1s 0.6s both;
    }

    .hero-btn-primary {
      padding: 12px 45px;
      border-radius: 99px;
      border: none;
      background: var(--orange);
      color: #fff;
      font-family: inherit;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.25s;
      box-shadow: 0 4px 20px rgba(255,156,39,0.4);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .hero-btn-primary:hover {
      background: var(--orange-dark);
      transform: translateY(-2px);
      box-shadow: 0 8px 28px rgba(255,156,39,0.5);
    }
    .hero-btn-secondary {
      padding: 12px 28px;
      border-radius: 99px;
      border: 1.5px solid rgba(255,255,255,0.35);
      background: rgba(255,255,255,0.08);
      color: #fff;
      font-family: inherit;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.25s;
      backdrop-filter: blur(8px);
    }
    .hero-btn-secondary:hover {
      background: rgba(255,255,255,0.18);
      border-color: rgba(255,255,255,0.6);
    }

    .hero-scroll {
      position: absolute;
      bottom: 36px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      color: rgba(255,255,255,0.5);
      font-size: 11px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      animation: heroFadeIn 1s 1s both;
    }
    .hero-scroll-line {
      width: 1px;
      height: 36px;
      background: rgba(255,255,255,0.3);
      animation: scrollLine 2s ease-in-out infinite;
    }
    @keyframes scrollLine {
      0%, 100% { transform: scaleY(1); opacity: 0.5; }
      50% { transform: scaleY(0.5); opacity: 1; }
    }

    /* ─── SECTION WRAPPER ─── */
    .section {
      max-width: 1200px;
      margin: 0 auto;
      padding: 100px 40px;
    }

    /* ─── SECTION HEADER ─── */
    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 32px;
      margin-bottom: 48px;
    }
    .section-label {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--orange);
      margin-bottom: 10px;
    }
    .section-label::before {
      content: '';
      display: block;
      width: 24px;
      height: 2px;
      background: var(--orange);
      border-radius: 2px;
    }
    .section-header .left h2 {
      font-size: clamp(26px, 3vw, 36px);
      font-weight: 700;
      line-height: 1.2;
      letter-spacing: -0.5px;
    }
    .section-header .left h2 span { color: var(--orange); }
    .section-header .left p {
      margin-top: 10px;
      max-width: 440px;
      font-size: 13.5px;
      color: var(--muted);
      line-height: 1.7;
    }
    .section-header .right {
      max-width: 320px;
      text-align: right;
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 10px;
    }
    .section-header .right p {
      font-size: 13px;
      color: var(--muted);
      line-height: 1.7;
    }
    .section-divider {
      width: 80px;
      height: 3px;
      background: var(--orange);
      border-radius: 3px;
    }

    /* ─── PROFIL ─── */
    .profil-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: start;
    }

    .profil-img-wrap {
      position: relative;
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow);
    }
    .profil-img-wrap::after {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: var(--radius);
      box-shadow: inset 0 0 0 1px rgba(255,255,255,0.1);
    }
    .profil-img-wrap img {
      width: 100%;
      height: 440px;
      object-fit: cover;
      display: block;
      transition: transform 0.5s ease;
    }
    .profil-img-wrap:hover img { transform: scale(1.03); }

    .profil-content h2 {
      font-size: clamp(26px, 3vw, 36px);
      font-weight: 700;
      letter-spacing: -0.5px;
      margin-bottom: 14px;
    }
    .profil-content h2 span { color: var(--orange); }

    .profil-content > p {
      font-size: 14px;
      color: var(--muted);
      line-height: 1.8;
      margin-bottom: 24px;
    }

    .profil-list {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      list-style: none;
      margin-bottom: 32px;
    }
    .profil-list li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 12.5px;
      color: #444;
      background: var(--white);
      padding: 12px 14px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--border);
      transition: border-color 0.2s;
    }
    .profil-list li:hover { border-color: rgba(255,156,39,0.4); }
    .profil-list i { color: var(--orange); font-size: 14px; margin-top: 2px; flex-shrink: 0; }

    .profil-stats {
      display: flex;
      gap: 24px;
      padding-top: 24px;
      border-top: 1px solid var(--border);
      align-items: center;
      flex-wrap: wrap;
    }
    .stat { flex: 1; min-width: 80px; }
    .stat h3 {
      font-size: 24px;
      color: var(--orange);
      font-weight: 700;
    }
    .stat p { font-size: 11px; color: var(--muted); margin-top: 2px; }

    .btn-outline {
      padding: 10px 22px;
      border-radius: 99px;
      border: 1.5px solid var(--orange);
      background: transparent;
      color: var(--orange);
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      white-space: nowrap;
    }
    .btn-outline:hover { background: var(--orange); color: #fff; }

    /* ─── ADA APA ─── */
    .ada-bg { background: var(--white); }
    .ada-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }
    .ada-card {
      background: var(--card-bg);
      border-radius: var(--radius);
      padding: 24px 20px 28px;
      border: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      gap: 12px;
      text-decoration: none;
      color: inherit;
      transition: all 0.3s cubic-bezier(.4,0,.2,1);
      position: relative;
      overflow: hidden;
    }
    .ada-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 3px;
      background: var(--orange);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.3s ease;
    }
    .ada-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-hover);
      border-color: transparent;
    }
    .ada-card:hover::before { transform: scaleX(1); }

    .ada-icon {
      width: 44px; height: 44px;
      border-radius: 12px;
      background: var(--orange-light);
      display: flex; align-items: center; justify-content: center;
    }
    .ada-icon i { color: var(--orange); font-size: 18px; }
    .ada-card h3 { font-size: 15px; font-weight: 600; color: var(--text); }
    .ada-card p { font-size: 12.5px; color: var(--muted); line-height: 1.7; flex: 1; }
    .ada-meta {
      font-size: 11px;
      color: var(--orange);
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 4px;
    }
    .ada-meta::before {
      content: '→';
      transition: transform 0.2s;
    }
    .ada-card:hover .ada-meta::before { transform: translateX(4px); }

    /* ─── KEUNGGULAN ─── */
    .keunggulan-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    .keunggulan-card {
      background: var(--white);
      border-radius: var(--radius);
      padding: 28px 24px;
      border: 1px solid var(--border);
      transition: all 0.3s;
      position: relative;
    }
    .keunggulan-card:hover {
      box-shadow: var(--shadow);
      border-color: rgba(255,156,39,0.25);
      transform: translateY(-3px);
    }
    .keunggulan-icon {
      width: 46px; height: 46px;
      border-radius: 14px;
      background: var(--orange-light);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 16px;
    }
    .keunggulan-icon i { color: var(--orange); font-size: 18px; }
    .keunggulan-card h3 { font-size: 15px; font-weight: 600; margin-bottom: 4px; }
    .keunggulan-tag { font-size: 11px; color: var(--orange); font-weight: 500; margin-bottom: 12px; }
    .keunggulan-card p { font-size: 13px; color: var(--muted); line-height: 1.75; }

    /* ─── KRITIK & SARAN ─── */
    .feedback-bg { background: var(--white); }
    .feedback-wrap {
      max-width: 700px;
      margin: 0 auto;
    }
    .feedback-form {
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 40px;
    }
    .feedback-header {
      text-align: center;
      margin-bottom: 32px;
    }
    .feedback-header .section-label { justify-content: center; }
    .feedback-header h2 {
      font-size: 30px;
      font-weight: 700;
      letter-spacing: -0.5px;
      margin: 10px 0 10px;
    }
    .feedback-header h2 span { color: var(--orange); }
    .feedback-header p { font-size: 13.5px; color: var(--muted); }

    .feedback-rating {
      margin-bottom: 24px;
    }
    .feedback-rating label {
      display: block;
      font-size: 13px;
      font-weight: 500;
      color: var(--text);
      margin-bottom: 10px;
    }
    .stars {
      display: flex;
      gap: 6px;
    }
    .stars i {
      font-size: 26px;
      color: #d1d5db;
      cursor: pointer;
      transition: color 0.15s, transform 0.15s;
    }
    .stars i:hover,
    .stars i.active { color: var(--orange); transform: scale(1.15); }

    .form-group { margin-bottom: 18px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px; }
    .form-group label, .form-row label {
      display: block;
      font-size: 12.5px;
      font-weight: 500;
      color: var(--text);
      margin-bottom: 6px;
    }
    .form-group input,
    .form-group select,
    .form-group textarea,
    .form-row input {
      width: 100%;
      padding: 11px 14px;
      border-radius: var(--radius-sm);
      border: 1.5px solid var(--border);
      background: var(--white);
      font-family: inherit;
      font-size: 13.5px;
      color: var(--text);
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus,
    .form-row input:focus {
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255,156,39,0.12);
    }
    .form-group textarea { resize: vertical; min-height: 120px; line-height: 1.6; }
    .form-group select { cursor: pointer; }

    .form-check {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 24px;
      font-size: 12.5px;
      color: var(--muted);
    }
    .form-check input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--orange); cursor: pointer; }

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
      box-shadow: 0 4px 16px rgba(255,156,39,0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .btn-submit:hover {
      background: var(--orange-dark);
      transform: translateY(-2px);
      box-shadow: 0 6px 24px rgba(255,156,39,0.4);
    }
    .btn-submit:active { transform: scale(0.98); }

    .feedback-success {
      display: none;
      text-align: center;
      padding: 48px 24px;
    }
    .feedback-success .success-icon {
      width: 70px; height: 70px;
      border-radius: 50%;
      background: rgba(16,185,129,0.12);
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 20px;
    }
    .feedback-success .success-icon i { font-size: 32px; color: #10b981; }
    .feedback-success h3 { font-size: 20px; font-weight: 600; margin-bottom: 8px; }
    .feedback-success p { font-size: 13.5px; color: var(--muted); }

    /* ─── FOOTER ─── */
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
      font-family: 'Playfair Display', serif;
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

    /* ─── TOAST ─── */
    .toast {
      position: fixed;
      bottom: 32px;
      right: 32px;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      padding: 14px 18px;
      display: flex;
      align-items: center;
      gap: 12px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.15);
      font-size: 13.5px;
      font-weight: 500;
      z-index: 999;
      transform: translateY(80px);
      opacity: 0;
      transition: all 0.4s cubic-bezier(.4,0,.2,1);
    }
    .toast.show { transform: none; opacity: 1; }
    .toast i { color: var(--orange); font-size: 18px; }
</style>
<body>
  <?php include '../component/navbar.php'; ?>
  
  <section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-particles"></div>
    <div class="hero-ctn">
      <div class="hero-badge"><i class="fa-solid fa-circle-dot"></i> Portal Informasi Malang Raya</div>
      <h1>JENDELA<br><span>MALANG</h1>
      <p class="hero-sub">Website untuk mengenal Malang Raya lebih dekat, mulai dari sejarah, kuliner, budaya hingga wisata. Cocok untuk kamu yang penasaran dan ingin mengenal lebih dalam tentang Malang Raya.</p>
      <div class="hero-actions">
        <button class="hero-btn-primary" onclick="document.getElementById('ada-apa').scrollIntoView({behavior:'smooth'})">
          Jelajahi
        </button>
        <button class="hero-btn-secondary" onclick="document.getElementById('profil').scrollIntoView({behavior:'smooth'})">Profil Malang</button>
      </div>
    </div>
    <div class="hero-scroll">
      <div class="hero-scroll-line"></div>
      Scroll
    </div>
  </section>

  <div id="profil">
    <div class="section">
      <div class="profil-grid">
        <div class="profil-img-wrap reveal">
          <img src="../assests/kampungwarna.jpg" alt="Kampung Warna Malang">
        </div>
        <div class="profil-content reveal reveal-delay-1">
          <div class="section-label">Tentang Kami</div>
          <h2>Profil <span>Malang Raya</span></h2>
          <p>Malang Raya berada di dataran tinggi Jawa Timur bagian selatan. Udaranya sejuk, suasananya tenang, dan punya perpaduan unik antara kota modern dan nuansa tempo dulu. Di sini ada kampus-kampus besar, kawasan wisata keluarga, sampai desa wisata dan pantai selatan yang eksotis.</p>
          <ul class="profil-list">
            <li><i class="fa-solid fa-landmark"></i><span>Kota Malang: pusat pendidikan, aktivitas urban, dan bangunan bersejarah peninggalan kolonial.</span></li>
            <li><i class="fa-solid fa-tree-city"></i><span>Kabupaten Malang: wilayah terluas dengan pegunungan, air terjun, dan deretan pantai di selatan.</span></li>
            <li><i class="fa-solid fa-mountain-sun"></i><span>Kota Batu: dikenal sebagai kota wisata dengan banyak taman rekreasi dan agrowisata.</span></li>
            <li><i class="fa-solid fa-users"></i><span>Warga yang heterogen: pelajar, wisatawan, dan komunitas kreatif yang aktif.</span></li>
          </ul>
          <div class="profil-stats">
            <div class="stat"><h3>2.332<span style="font-size:14px"> km²</span></h3><p>Total luas wilayah</p></div>
            <div class="stat"><h3>3</h3><p>Wilayah Utama</p></div>
            <div class="stat"><h3>41</h3><p>Kecamatan</p></div>
            <a href="./profilMalang.php"><button class="btn-outline">Lihat peta & data</button></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="ada-bg" id="ada-apa">
    <div class="section">
      <div class="section-header reveal">
        <div class="left">
          <div class="section-label">Eksplorasi</div>
          <h2>Ada apa saja di <span>Malang Raya</span></h2>
          <p>Kategori utama yang akan kamu jelajahi. Ayo mengenal Malang Raya lewat JendelaMalang.</p>
        </div>
        <div class="right">
          <p>JendelaMalang membantu kamu mengenal Malang tanpa merasa "overload" informasi.</p>
          <div class="section-divider"></div>
        </div>
      </div>
      <div class="ada-grid">
        <a href="../pages/sejarah.php" class="ada-card reveal reveal-delay-1">
          <div class="ada-icon"><i class="fa-solid fa-timeline"></i></div>
          <h3>Sejarah</h3>
          <p>Bahas singkat perjalanan Malang sejak era kerajaan, masa kolonial, sampai perkembangan kota modern.</p>
          <div class="ada-meta">Artikel ringkas & mudah dipahami</div>
        </a>
        <a href="../pages/kuliner.php" class="ada-card reveal reveal-delay-2">
          <div class="ada-icon"><i class="fa-solid fa-bowl-food"></i></div>
          <h3>Kuliner Khas</h3>
          <p>Referensi makanan legendaris dan spot makan favorit mulai dari angkringan sampai kafe kekinian.</p>
          <div class="ada-meta">Dilengkapi rekomendasi lokasi</div>
        </a>
        <a href="../pages/budaya.php" class="ada-card reveal reveal-delay-3">
          <div class="ada-icon"><i class="fa-solid fa-masks-theater"></i></div>
          <h3>Budaya & Tradisi</h3>
          <p>Kesenian lokal, kampung tematik, dan agenda budaya yang mencerminkan karakter warga Malang.</p>
          <div class="ada-meta">Cocok untuk tugas & riset</div>
        </a>
        <a href="../pages/wisata.php" class="ada-card reveal reveal-delay-4">
          <div class="ada-icon"><i class="fa-solid fa-map-location-dot"></i></div>
          <h3>Wisata & Alam</h3>
          <p>Rangkuman destinasi alam, taman rekreasi, dan spot foto yang paling sering diburu wisatawan.</p>
          <div class="ada-meta">Bisa jadi inspirasi trip</div>
        </a>
      </div>
    </div>
  </div>

  <div>
    <div class="section">
      <div class="section-header reveal">
        <div class="left">
          <div class="section-label">Keunggulan</div>
          <h2>Mengapa <span>JendelaMalang</span>?</h2>
          <p>Dirancang supaya nyaman dipakai pelajar, wisatawan, maupun warga lokal yang butuh informasi cepat dan rapi.</p>
        </div>
        <div class="right">
          <p>Fokus kami adalah menyajikan informasi yang ringkas, terstruktur, dan enak dibaca, tanpa mengorbankan isi.</p>
          <div class="section-divider"></div>
        </div>
      </div>
      <div class="keunggulan-grid">
        <div class="keunggulan-card reveal reveal-delay-1">
          <div class="keunggulan-icon"><i class="fa-solid fa-layer-group"></i></div>
          <h3>Struktur Rapi & Terarah</h3>
          <div class="keunggulan-tag">Navigasi jelas, tidak bikin bingung</div>
          <p>Konten dibagi per kategori: sejarah, kuliner, budaya, dan wisata. Kamu bisa fokus ke topik yang dibutuhkan tanpa harus scroll panjang dan nyasar.</p>
        </div>
        <div class="keunggulan-card reveal reveal-delay-2">
          <div class="keunggulan-icon"><i class="fa-solid fa-book-open-reader"></i></div>
          <h3>Bahasa Ringan untuk Tugas</h3>
          <div class="keunggulan-tag">Cocok buat pelajar & mahasiswa</div>
          <p>Teks dibuat dengan gaya informatif tapi tetap santai, sehingga nyaman dibaca untuk referensi tugas, presentasi, ataupun sekadar menambah wawasan.</p>
        </div>
        <div class="keunggulan-card reveal reveal-delay-3">
          <div class="keunggulan-icon"><i class="fa-solid fa-location-dot"></i></div>
          <h3>Terhubung dengan Peta & Data</h3>
          <div class="keunggulan-tag">Visual wilayah Malang Raya</div>
          <p>Informasi tidak hanya berupa teks. Halaman peta & data membantu kamu memahami posisi wilayah dan gambaran angka-angka penting secara visual.</p>
        </div>
      </div>
    </div>
  </div>
<div class="feedback-bg" id="kritik-saran">
  <div class="section">
    <div class="feedback-wrap">

      <form class="feedback-form reveal" id="feedbackForm" onsubmit="submitFeedback(event)">

        <input
        type="hidden"
        name="rating"
        id="ratingInput">

        <div class="feedback-header">
          <div class="section-label" style="justify-content:center">
            Suara Kamu
          </div>

          <h2>Kritik & <span>Saran</span></h2>

          <p>
            Bantu kami menjadi lebih baik.
            Pendapat kamu sangat berarti untuk perkembangan JendelaMalang.
          </p>
        </div>

        <div class="feedback-rating">

          <label>
            Bagaimana penilaianmu terhadap website ini?
          </label>

          <div class="stars" id="stars">
            <i class="fa-solid fa-star" data-val="1"></i>
            <i class="fa-solid fa-star" data-val="2"></i>
            <i class="fa-solid fa-star" data-val="3"></i>
            <i class="fa-solid fa-star" data-val="4"></i>
            <i class="fa-solid fa-star" data-val="5"></i>
          </div>

        </div>

        <div class="form-row">

          <div>

            <label>Nama</label>

            <input
            type="text"
            name="nama"
            placeholder="Nama kamu">

          </div>

          <div>

            <label>Email (opsional)</label>

            <input
            type="email"
            name="email"
            placeholder="email@contoh.com">

          </div>

        </div>

        <div class="form-group">

          <label>Kategori</label>

          <select name="kategori">

            <option value="">
              Pilih kategori
            </option>

            <option>Tampilan Website</option>
            <option>Konten & Informasi</option>
            <option>Kecepatan & Performa</option>
            <option>Navigasi & Kemudahan</option>
            <option>Fitur & Saran Baru</option>
            <option>Lainnya</option>

          </select>

        </div>

        <div class="form-group">

          <label>Pesan</label>

          <textarea
          name="pesan"
          placeholder="Tulis kritik, saran, atau apresiasimu di sini..."></textarea>

        </div>

        <div class="form-check">

          <input
          type="checkbox"
          id="anonim"
          name="anonim">

          <label for="anonim">
            Kirim secara anonim
          </label>

        </div>

        <button class="btn-submit" type="submit">
    <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
  </button>

</form>

<div
class="feedback-success"
id="feedbackSuccess"
style="background:var(--card-bg);border:1px solid var(--border);border-radius:var(--radius)">

  <div class="success-icon">
    <i class="fa-solid fa-check"></i>
  </div>

  <h3>Terima kasih!</h3>

  <p>
    Pesan kamu sudah berhasil terkirim.
    Kami akan membaca setiap masukan dan terus berusaha menjadi lebih baik.
  </p>

  <button
  class="btn-outline"
  style="margin-top:20px"
  onclick="resetFeedback()">

    Kirim lagi

  </button>

</div>
      
    </div>
  </div>
</div>

  <div class="toast" id="toast">
    <i class="fa-solid fa-circle-check"></i>
    <span id="toastMsg">Berhasil!</span>
  </div>
 
  <?php include '../component/backToTop.php' ?>
  <?php include '../component/footer.php'?>
    <script src="../js/landingPage.js"></script>
</body>
</html>