<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biaya Pendidikan | SALUT Karawang</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #f4f8ff;
      color: #003366;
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

    /* Hero Section */
    .hero {
      position: relative;
      height: 400px;
      background: url('{{ asset('image/Manage money-cuate.png') }}') center/cover no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
    }

    .hero-text {
      position: relative;
      z-index: 2;
      padding: 0 20px;
      max-width: 800px;
    }

    .hero-text h1 {
      font-size: 2.8rem;
      margin-bottom: 15px;
      font-weight: 700;
    }

    .hero-text p {
      font-size: 1.2rem;
      color: #fff;
      line-height: 1.6;
    }

    .highlight-text {
      color: #FFD43B;
      font-weight: 600;
    }

    /* Content Section */
    section {
      max-width: 900px;
      margin: 60px auto;
      background: white;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      padding: 40px 50px;
    }

    h2 {
      color: #004a99;
      font-size: 1.5rem;
      margin-bottom: 15px;
      border-left: 6px solid #004a99;
      padding-left: 10px;
    }

    p, ul {
      line-height: 1.8;
      color: #333;
    }

    ul {
      padding-left: 20px;
    }

    li {
      margin-bottom: 6px;
    }

    .btn {
      display: inline-block;
      background: #004a99;
      color: white;
      text-decoration: none;
      padding: 12px 22px;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
      margin-top: 20px;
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
    }
  </style>
</head>
<body>

  <!-- 🔝 NAVBAR -->
  <nav>
     <a href="{{ url('/') }}" class="nav-logo">
  <img src="{{ asset('image/logo.png') }}" alt="Logo UT" class="logo-img">
  SALUT Karawang
</a>
    <div class="nav-links">
      <a href="{{ url('/tanya-salut') }}">Tanya</a>
      <a href="{{ url('/pendaftaran') }}">Pendaftaran</a>
      <a href="{{ url('/jurusan') }}">Jurusan</a>
      <a href="{{ url('/pembelajaran') }}">Pembelajaran</a>
      <a href="{{ url('/kendala') }}">Kendala</a>
      <a href="{{ url('/biaya') }}" style="color:#FFD43B;">Biaya</a>
      <a href="{{ url('/ujian') }}">Ujian</a>
      <a href="{{ url('/tentang') }}">Tentang</a>
    </div>
  </nav>

  <!-- 🎓 HERO -->
  <div class="hero">
    <div class="hero-text">
      <h1>Biaya Pendidikan Universitas Terbuka</h1>
      <p>Raih pendidikan berkualitas dengan biaya terjangkau bersama
        <span class="highlight-text">Universitas Terbuka</span> melalui
        <span class="highlight-text">SALUT Karawang</span>.
      </p>
    </div>
  </div>

  <!-- 🧾 SIPAS Semi -->
  <section>
    <h2>🎓 SIPAS Semi (Khusus PGSD)</h2>
    <p>SIPAS Semi adalah sistem paket semester dengan sebagian tutorial tatap muka (TTM) dan sebagian belajar mandiri. Program ini khusus bagi mahasiswa <b>PGSD</b> (Pendidikan Guru Sekolah Dasar).</p>
    <ul>
      <li><b>PGSD In-Service:</b> Rp 1.700.000 / semester</li>
      <li><b>PGSD Pre-Service:</b> Rp 2.000.000 / semester</li>
    </ul>
  </section>

  <!-- 🧾 SIPAS Non TTM -->
  <section>
    <h2>💻 SIPAS Non TTM</h2>
    <p>Sistem Paket Semester tanpa tatap muka, seluruh kegiatan pembelajaran dilakukan secara daring melalui Tutorial Online (TUTON).</p>
    <p><b>Program Studi</b></p>
    <ul>
      <li>Diploma <b>Rp 1.115.000/Semester</b></li> 
      <li>Perencanaan Wilaah dan Kota <b>Rp 1.750.000/Semester</b></li>
      <li>Sistem Informasi <b>Rp 1.800.000/Semester</b></li>
      <li>Pariwisata <b>Rp 1.900.000/Semester</b></li>
      <li>Pendidikan Agama Islam <b>Rp 1.500.000/Semester</b></li>
      <li>Sains Data <b>Rp 1.900.000/Semester</b></li>
      <li>Perpajakan <b>Rp 1.800.000/Semester</b></li>
      <li>PGSD (In Service) <b>Rp 1.600.000/Semester</b></li>
      <li>PGSD (Pre Service) <b>Rp 1.900.000/Semester</b></li>
      <li>PGPAUD (In Service) <b>Rp 2.000.000/Semester</b></li>
      <li>PGPAUD (Pre Service) <b>Rp 2.400.000/Semester</b></li>
      <li>Program Studi Lainnya <b>Rp 1.300.000/Semester</b></li>
    </ul>
  </section>

  <!-- 🧾 Non SIPAS -->
  <section>
    <h2>📚 Non SIPAS (Sistem Non Paket Semester)</h2>
    <p>Mahasiswa dapat memilih mata kuliah setiap semester dengan batas 24 SKS.</p>
    <ul>
      <li>FEB: Rp 36.000 – Rp 80.000 / SKS</li>
      <li>FST: Rp 36.000 – Rp 85.000 / SKS</li>
      <li>FHISIP: Rp 36.000 – Rp 75.000 / SKS</li>
      <li>FKIP: Rp 41.000 – Rp 70.000 / SKS</li>
    </ul>
  </section>

  <!-- 🧾 Keterangan -->
  <section>
    <h2>💡 Keterangan Tambahan</h2>
    <ul>
      <li><b>Biaya Admisi (Pendaftaran) Mahasiswa Baru:</b> Rp 100.000</li>
      <li><b>Biaya Admisi (Pendaftaran) RPL (Transfer SKS):</b> Rp 400.000</li>
      <li><b>Biaya Almamater (ALMET):</b> Rp 200.000</li>
      <li><b>Biaya Komitmen (Pengelolaan) SALUT:</b> Rp 500.000</li>
    </ul>
    <p>Tim SALUT Karawang siap membantu proses pendaftaran dan informasi biaya kuliah dengan ramah dan cepat.</p>
    <a href="https://wa.me/6285133499418?text=Halo%20SALUT%20Karawang%2C%20saya%20ingin%20menanyakan%20biaya%20kuliah%20melalui%20SALUT." target="_blank" class="btn">💬 Gabung SALUT Karawang Sekarang!</a>
  </section>

  <footer>
    &copy; {{ date('Y') }} SALUT Karawang | Universitas Terbuka
  </footer>

</body>
</html>
