<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .back-to-top {
      position: fixed;
      bottom: 32px;
      left: 32px;
      width: 42px; height: 42px;
      border-radius: 50%;
      background: var(--orange);
      border: none;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 4px 16px rgba(255,156,39,0.35);
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.3s;
      z-index: 50;
    }
    .back-to-top.show { opacity: 1; transform: none; }
    .back-to-top:hover { background: var(--orange-dark); transform: translateY(-3px); }
</style>
<body>
     <button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Kembali ke atas">
    <i class="fa-solid fa-chevron-up"></i>
  </button>

  <script>
        window.addEventListener('scroll', () => {
      document.getElementById('header').classList.toggle('scrolled', window.scrollY > 20);
      document.getElementById('backToTop').classList.toggle('show', window.scrollY > 400);
    });
  </script>
</body>
</html>