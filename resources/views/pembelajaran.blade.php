<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembelajaran | SALUT Karawang</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #E8F3FF 0%, #CDE4FF 100%);
      color: #003366;
      line-height: 1.8;
    }

    /* NAVBAR */
    nav {
      background: #003366;
      padding: 15px 8%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .nav-logo {
  display: flex;
  align-items: center; /* sejajarkan logo dan teks di tengah vertikal */
  color: #fff;
  font-weight: 700;
  font-size: 1.15rem;
  text-decoration: none;
  gap: 10px; /* jarak antara logo dan tulisan */
}

.nav-logo .logo-img {
  height: 40px; /* sedikit lebih tinggi biar proporsional */
  width: auto;
  object-fit: contain;
  border-radius: 4px;
  vertical-align: middle;
}


    .nav-links a {
      color: white;
      margin-left: 20px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .nav-links a:hover {
      color: #FFD43B;
    }

    /* HERO */
    .hero {
      position: relative;
      width: 100%;
      height: 400px;
      background: url('image/Exams-cuate.png') center center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
    }

    .hero-text {
      position: relative;
      color: white;
      text-align: center;
      z-index: 2;
      max-width: 850px;
      padding: 0 20px;
    }

    .hero-text h1 {
      font-size: 2.8rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .hero-text p {
      font-size: 1.2rem;
    }

    /* SECTION */
    .section {
      max-width: 1100px;
      margin: 60px auto;
      background: white;
      padding: 50px 60px;
      border-radius: 25px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .content {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 50px;
      margin-bottom: 80px;
      flex-wrap: wrap;
    }

    .content img {
      width: 100%;
      max-width: 480px;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      display: block;
      margin: 0 auto;
    }

    .text {
      flex: 1;
      color: #333;
      text-align: justify;
    }

    h2 {
      color: #004a99;
      font-size: 1.8rem;
      margin-bottom: 15px;
      text-align: center;
      position: relative;
    }

    h2::after {
      content: '';
      display: block;
      width: 60px;
      height: 4px;
      background: #004a99;
      border-radius: 2px;
      margin: 5px auto 20px;
    }

    h3 {
      color: #004a99;
      margin-top: 20px;
      margin-bottom: 10px;
    }

    p {
      margin-bottom: 15px;
    }

    ul {
      padding-left: 20px;
      margin-top: 0;
      margin-bottom: 15px;
    }

    li {
      margin-bottom: 8px;
      text-align: justify;
    }

    .btn {
      display: inline-block;
      background: #004a99;
      color: white;
      text-decoration: none;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn:hover {
      background: #FFD43B;
      color: #003366;
    }

    footer {
      background: #003366;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 60px;
      font-size: 0.9rem;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
      .content {
        flex-direction: column;
        text-align: center;
        gap: 25px;
      }

      .text {
        text-align: justify;
      }

      .content img {
        width: 90%;
      }

      h2 {
        font-size: 1.6rem;
      }
    }
  </style>
</head>
<body>

  <nav>
     <a href="{{ url('/') }}" class="nav-logo">
  <img src="{{ asset('image/logo.png') }}" alt="Logo UT" class="logo-img">
  SALUT Karawang
</a>
    <div class="nav-links">
      <a href="{{ url('/tanya-salut') }}">Tanya</a>
      <a href="{{ url('/pendaftaran') }}">Pendaftaran</a>
      <a href="{{ url('/jurusan') }}">Jurusan</a>
      <a href="{{ url('/pembelajaran') }}" style="color:#FFD43B;">Pembelajaran</a>
      <a href="{{ url('/kendala') }}">Kendala</a>
      <a href="{{ url('/biaya') }}">Biaya</a>
      <a href="{{ url('/ujian') }}">Ujian</a>
      <a href="{{ url('/tentang') }}">Tentang</a>
    </div>
  </nav>

  <div class="hero">
    <div class="hero-text">
      <h1>Sistem Pembelajaran Universitas Terbuka</h1>
      <p>Belajar fleksibel dan mandiri bersama Universitas Terbuka melalui SALUT Karawang</p>
    </div>
  </div>

  <section class="section">
    <div class="content">
      <div class="text">
        <h2>1. Perkuliahan di Universitas Terbuka</h2>
        <p>Universitas Terbuka (UT) menggunakan sistem belajar jarak jauh yang dirancang agar mahasiswa bisa belajar secara fleksibel di mana saja dan kapan saja. Salah satu bentuknya adalah sistem <b>SIPAS</b> dan <b>Non-SIPAS</b>.</p>
        <h3>📚 SIPAS (Sistem Paket Semester)</h3>
        <ul>
          <li><b>SIPAS Non-TTM</b>: seluruh proses belajar dilakukan mandiri menggunakan bahan ajar cetak/digital, tanpa pertemuan tatap muka.</li>
          <li><b>SIPAS Semi</b>: selain belajar mandiri, mahasiswa juga mendapat sesi bimbingan atau tutorial tatap muka terbatas.</li>
        </ul>

        <h3>📝 Non-SIPAS</h3>
        <p>Pada sistem Non-SIPAS, mahasiswa dapat memilih sendiri mata kuliah yang ingin diambil setiap semester. Sistem ini memberi kebebasan penuh dalam menentukan beban studi sesuai kemampuan dan waktu belajar.</p>

        <h3>🎓 RPL (Rekognisi Pembelajaran Lampau)</h3>
        <ul>
          <li><b>Transfer SKS</b>: bagi lulusan perguruan tinggi lain yang ingin melanjutkan studi di UT.</li>
          <li><b>Perolehan SKS</b>: untuk mahasiswa yang memiliki pengalaman kerja relevan dengan bidang studinya.</li>
        </ul>
      </div>
      <img src="image/Digital presentation-amico.png" alt="Perkuliahan">
    </div>

    <div class="content">
      <div class="text">
        <h2>2. Pembelajaran Mandiri</h2>
        <p>Sistem belajar di UT bersifat <b>mandiri</b>. Mahasiswa dituntut untuk aktif dalam mengatur waktu, membaca bahan ajar, mengikuti tutorial, dan menyelesaikan tugas. Bahan ajar disediakan dalam bentuk <b>modul cetak</b>, <b>digital (e-modul)</b>, <b>video pembelajaran</b>, hingga <b>tutorial online</b>.</p>
        <p>Selain itu, UT juga menyediakan berbagai platform seperti <b>Tuton (Tutorial Online)</b> dan <b>Tuweb (Tutorial Webinar)</b> untuk membantu mahasiswa memahami materi perkuliahan secara lebih interaktif.</p>
      </div>
      <img src="image/Studying-cuate.png" alt="Pembelajaran Mandiri">
    </div>

    <div class="content">
      <div class="text">
        <h2>3. Jenis Layanan Bantuan Belajar</h2>
        <ul>
          <li><b>Tutorial Tatap Muka (TTM)</b> — bimbingan langsung bersama tutor di lokasi tertentu.</li>
          <li><b>Tutorial Online (TUTON)</b> — layanan belajar melalui laman resmi UT dengan aktivitas diskusi dan tugas online.</li>
          <li><b>Tugas Mata Kuliah (TMK)</b> — latihan dan evaluasi mandiri yang menjadi bagian dari penilaian.</li>
          <li><b>Tutorial Webinar (TUWEB)</b> — pembelajaran interaktif melalui sesi webinar dengan tutor dan mahasiswa lain.</li>
        </ul>
      </div>
      <img src="image/Digital presentation-cuate.png" alt="Layanan Pembelajaran">
    </div>

    <a href="{{ url('/') }}" class="btn">← Kembali ke Beranda</a>
  </section>

  <footer>
    &copy; {{ date('Y') }} SALUT Karawang | Universitas Terbuka
  </footer>

</body>
</html>
