<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sejarah Malang - JendelaMalang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../style/sejarah.cs">
</head>
<style>
  
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior: smooth; }

body {
  font-family: 'Poppins', sans-serif;
  background: var(--light);
  color: var(--text);
  overflow-x: hidden;
}

img { display:block; width:100%; height:100%; object-fit:cover; }

::-webkit-scrollbar { width:5px; }
::-webkit-scrollbar-thumb { background: var(--orange-light); border-radius:99px; }

    
    .oren{
      color:#FF9C27;
    }

    .sej-wrap{
      max-width:1200px;
      margin:0 auto;
      padding:2.8rem 1.5rem 3rem;
    }

    .sej-head{
      margin-top:10px;
      margin-bottom:26px;
      text-align:center;
    }

    .sej-head h1{
      font-size:34px;
      margin-bottom:8px;
    }

   

    .sej-head p{
      font-size:13px;
      color:#6b7280;
      max-width:640px;
      margin:0 auto;
    }

    .sej-box{
      max-width:1050px;
      margin:0 auto 26px auto;
      background:#ffffff;
      border-radius:16px;
      padding:18px 18px 20px;
      box-shadow:0 10px 24px rgba(15,23,42,0.12);
      border:1px solid #E5E7EB;
      border-top:4px solid #FF9C27;
    }

    .sej-box:last-of-type{
      margin-bottom:18px;
    }

    .sej-title{
      margin-bottom:10px;
      text-align:left;
    }

    .sej-title h2{
      font-size:20px;
      margin-bottom:4px;
    }

    .sej-title small{
      font-size:11px;
      color:#6b7280;
    }

    .sej-layout{
      display:grid;
      grid-template-columns:2fr 1.2fr;
      gap:18px;
      align-items:flex-start;
      margin-top:6px;
    }

    .sej-text{
      font-size:13px;
      line-height:1.8;
      color:#374151;
      text-align:justify;
    }

    .sej-text p{
      margin-bottom:10px;
    }

    .sej-text p:last-child{
      margin-bottom:0;
    }

    .sej-imgbox{
      background:#F3F4F6;
      border-radius:12px;
      overflow:hidden;
      border:1px solid #E5E7EB;
      font-size:11px;
      color:#6b7280;
    }

    .sej-imgbox img{
      width:100%;
      height:170px;
      object-fit:cover;
      display:block;
    }

    .sej-imgket{
      padding:8px 10px;
    }

    .sej-src{
      max-width:1050px;
      margin:0 auto;
      font-size:11px;
      color:#6b7280;
      padding-top:10px;
      border-top:1px dashed #D1D5DB;
    }

    .sej-src a{
      color:#FF9C27;
      text-decoration:none;
    }

    .sej-src a:hover{
      text-decoration:underline;
    }

    .nav-aktif {
      color: #FF9C27;
      font-weight: 500;
    }

    .nav-link {
      color: #f7f7f7;
      font-weight: 500;
    }

        .footer-full {
    width: 100%;
    background: #000000;
    color: #ffffff;
    margin-top: 40px;
    
  }

  .footer-wrapper {
    max-width: 1200px;
    margin: 0 auto;
    padding: 28px 24px 18px;
    display: flex;
    justify-content: space-between;
    gap: 102px;
  }

  .footer-logo {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 6px;
  }

  .oren {
    color: #ff9b13;
  }

  .footer-teks {
    font-size: 13px;
    color: #d1d5db;
    max-width: 320px;
  }

  .footer-menu h4,
  .footer-kanan h4 {
    font-size: 14px;
    margin-bottom: 10px;
    font-weight: 600;
  }

  .footer-menu ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .footer-menu a {
    font-size: 13px;
    color: #e5e7eb;
    text-decoration: none;
    transition: 0.15s;
  }

  .footer-menu a:hover {
    color: #ff9b13;
  }

  .footer-teks-kecil {
    font-size: 13px;
    color: #d1d5db;
    margin-bottom: 4px;
  }

  .footer-bottom {
    border-top: 1px solid #111827;
    margin-top: 8px;
    padding: 10px 24px 14px;
    font-size: 11px;
    color: #9ca3af;
    display: flex;
    justify-content: center;
  }

    .footer-bottom {
      text-align: center;
      padding-inline: 18px;
    }

    @media(max-width:850px){
      .sej-layout{
        grid-template-columns:1fr;
      }

      .sej-imgbox img{
        height:190px;
      }
    }

    @media(max-width:640px){
      .sej-wrap{
        padding:2.4rem 1.1rem 2.5rem;
      }
      .sej-head h1{
        font-size:28px;
      }
      .sej-box{
        padding:16px 14px 18px;
      }
    }

    
</style>
<body>
<?php include '../component/navbar.php' ?>

<?php
include '../backend/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM sejarah ORDER BY id ASC");
?>
<main class="sej-wrap">
  <section class="sej-head">
    <h1>Sejarah <span class="oren">Malang</span></h1>
    <p>
      Perjalanan sejarah Malang dimulai dari masa kerajaan-kerajaan kuno, berlanjut ke masa kolonial, hingga akhirnya
      berkembang sebagai kota perjuangan, pendidikan, dan wisata di era kemerdekaan Indonesia.
    </p>
  </section>

<?php while($row = mysqli_fetch_assoc($query)) : ?>
  

<section class="sej-box">
    <div class="sej-title">
        <h2><?= htmlspecialchars($row['judul']) ?></h2>
        <small><?= htmlspecialchars($row['subjudul']) ?></small>
    </div>

    <div class="sej-layout">
        <div class="sej-text">

            <?php
            $paragraphs = explode("\n", $row['isi']);

            foreach($paragraphs as $p) {
                if(trim($p) != '') {
                    echo "<p>" . htmlspecialchars($p) . "</p>";
                }
            }
            ?>

        </div>

        <div class="sej-imgbox">
            <img src="../assets/uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="">
            
            <div class="sej-imgket">
                <?= htmlspecialchars($row['keterangan_gambar']) ?>
            </div>
        </div>
    </div>
</section>

<?php endwhile; ?>
  <div class="sej-src">
    Berdasarkan tulisan sejarah yang dimuat pada laman resmi Pemerintah Kota Malang:
    <a href="https://malangkota.go.id/sejarah-malang/" target="_blank">malangkota.go.id/sejarah-malang</a>.
  </div>

</main>
<?php include '../component/backToTop.php' ?>
<?php include '../component/footer.php' ?>
</body>
</html>
