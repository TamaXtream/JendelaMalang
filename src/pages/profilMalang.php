<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peta & Data Malang Raya - JendelaMalang</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../style/profilMalang.css">
     <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <?php include '../component/navbar.php' ?>
  <main>
    <section class="section-header">
      <div class="header-left">
        <h1>Peta & Data <span>Malang Raya</span></h1>
        <p>
          Halaman ini menampilkan peta lokasi Malang Raya dan data dasar yang bisa membantu kamu memahami
          gambaran wilayahnya secara cepat.
        </p>
      </div>
      <div class="header-right">
        Informasi di sini cocok dipakai sebagai pengenalan sebelum kamu masuk ke bahasan sejarah, budaya,
        kuliner, maupun wisata di halaman lain.
        <div class="accent-line"></div>
      </div>
    </section>

    <section class="layout-grid">
      <section class="card-data">
        <div class="card-header">
          <div class="card-header-left">
            <h2>Peta Malang Raya</h2>
            <p>Letak Kota Malang, Kabupaten Malang, dan Kota Batu di wilayah Jawa Timur.</p>
          </div>
          <div class="badge-kecil">
            Peta wilayah
          </div>
        </div>

        <div class="map-box">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d507023.7231627371!2d112.27327481640622!3d-8.002041200000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd62821261d09f7%3A0x3027a76e352bc70!2sMalang%20Raya!5e0!3m2!1sid!2sid!4v1700000000001"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>

        <div class="data-ringkas">
          <div class="kotak-angka">
            <div class="teks-label">Total luas Malang Raya</div>
            <div class="teks-nilai">2.332 km²</div>
            <div class="teks-ket-kecil">Gabungan Kota Malang, Kab. Malang, dan Kota Batu</div>
          </div>
          <div class="kotak-angka">
            <div class="teks-label">Jumlah kecamatan</div>
            <div class="teks-nilai">41 kecamatan</div>
            <div class="teks-ket-kecil">Total kecamatan di tiga wilayah</div>
          </div>
          <div class="kotak-angka">
            <div class="teks-label">Jumlah wilayah utama</div>
            <div class="teks-nilai">3 wilayah</div>
            <div class="teks-ket-kecil">Kota Malang, Kab. Malang, dan Kota Batu</div>
          </div>
        </div>

        <div class="judul-kecil">
          Ringkasan tiga wilayah di Malang Raya
        </div>
        <div class="tabel">
          <table>
            <thead>
              <tr>
                <th>Wilayah</th>
                <th>Kategori</th>
                <th>Ciri utama</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Kota Malang</td>
                <td>Kota</td>
                <td>Pusat pendidikan, aktivitas perkotaan, dan bangunan peninggalan kolonial.</td>
              </tr>
              <tr>
                <td>Kabupaten Malang</td>
                <td>Kabupaten</td>
                <td>Wilayah terluas dengan pegunungan, persawahan, dan pantai selatan.</td>
              </tr>
              <tr>
                <td>Kota Batu</td>
                <td>Kota</td>
                <td>Dikenal sebagai kota wisata dengan banyak taman rekreasi dan agrowisata.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <aside class="card-data">
        <div class="card-header">
          <div class="card-header-left">
            <h2>Angka Penting Malang Raya</h2>
            <p>Data numerik singkat yang memudahkan kamu melihat skala penduduk dan wilayah.</p>
          </div>
        </div>

        <ul class="daftar-data-angka">
          <li class="data-baris">
            <div>
              <div class="data-judul">Penduduk Kota Malang</div>
              <div class="data-ket">Berdasarkan data BPS Kota Malang tahun 2023</div>
            </div>
            <div class="data-nilai">843.810 jiwa</div>
          </li>

          <li class="data-baris">
            <div>
              <div class="data-judul">Penduduk Kab. Malang</div>
              <div class="data-ket">Berdasarkan data BPS Kabupaten Malang tahun 2023</div>
            </div>
            <div class="data-nilai">2.654.448 jiwa</div>
          </li>

          <li class="data-baris">
            <div>
              <div class="data-judul">Penduduk Kota Batu</div>
              <div class="data-ket">Berdasarkan data BPS Kota Batu tahun 2023</div>
            </div>
            <div class="data-nilai">220.200 jiwa</div>
          </li>

          <li class="data-baris">
            <div>
              <div class="data-judul">Kecamatan di Kota Malang</div>
              <div class="data-ket">Berdasarkan profil wilayah Kota Malang</div>
            </div>
            <div class="data-nilai">5 kecamatan</div>
          </li>

          <li class="data-baris">
            <div>
              <div class="data-judul">Kecamatan di Kab. Malang</div>
              <div class="data-ket">Berdasarkan profil wilayah Kabupaten Malang</div>
            </div>
            <div class="data-nilai">33 kecamatan</div>
          </li>

          <li class="data-baris">
            <div>
              <div class="data-judul">Kecamatan di Kota Batu</div>
              <div class="data-ket">Berdasarkan profil wilayah Kota Batu</div>
            </div>
            <div class="data-nilai">3 kecamatan</div>
          </li>

          <li class="data-baris">
            <div>
              <div class="data-judul">Perguruan tinggi di Kota Malang</div>
              <div class="data-ket">Berdasarkan beberapa direktori perguruan tinggi di Kota Malang</div>
            </div>
            <div class="data-nilai">15 kampus</div>
          </li>
        </ul>

        <div class="teks-catatan">
          Angka-angka di atas dirangkum dari Badan Pusat Statistik (BPS) Kota Malang, Kabupaten Malang, dan Kota Batu,
          profil wilayah pemerintah daerah, serta beberapa direktori kampus yang memuat data perguruan tinggi di Kota Malang.
        </div>
      </aside>
    </section>
  </main>
  <?php include '../component/footer.php' ?>
</body>
</html>
