<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Program & Jurusan | SALUT Karawang</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #E8F3FF 0%, #CDE4FF 100%);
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

    /* === HERO === */
    .hero {
      position: relative;
      width: 100%;
      height: 380px;
      background: url('{{ asset('image/Education-cuate.png') }}') center center/cover no-repeat;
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
    }

    .hero-text h1 {
      font-size: 2.8rem;
      font-weight: 700;
      margin: 0;
    }

    .hero-text p {
      font-size: 1.1rem;
      margin-top: 10px;
    }

    /* === GRID FAKULTAS === */
    .faculty-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 30px;
      padding: 60px 10%;
    }

    @media (max-width: 768px) {
      .faculty-grid {
        grid-template-columns: 1fr;
      }
    }

    .faculty-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 18px rgba(0,0,0,0.1);
      transition: 0.3s;
      overflow: hidden;
    }

    .faculty-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 28px rgba(0,0,0,0.15);
    }

    .faculty-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .faculty-card h3 {
      font-size: 1.4rem;
      color: #004a99;
      margin: 15px 20px 10px;
      text-align: center;
    }

    .faculty-card ul {
      list-style: none;
      padding: 0 25px 25px;
      margin: 0;
    }

    .faculty-card ul li {
      color: #333;
      padding: 5px 0;
      font-size: 0.95rem;
    }

    .faculty-card ul li::before {
      content: "📘 ";
    }

    footer {
      background: #003366;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
      font-size: 0.9rem;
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
      <a href="{{ url('/jurusan') }}" style="color:#FFD43B;">Jurusan</a>
      <a href="{{ url('/pembelajaran') }}">Pembelajaran</a>
      <a href="{{ url('/kendala') }}">Kendala</a>
      <a href="{{ url('/biaya') }}">Biaya</a>
      <a href="{{ url('/ujian') }}">Ujian</a>
      <a href="{{ url('/tentang') }}">Tentang</a>
    </div>
  </nav>

  <!-- 🏫 HERO SECTION -->
  <div class="hero">
    <div class="hero-text">
      <h1>Program & Jurusan</h1>
      <p>Temukan jurusan yang sesuai dengan minat dan masa depanmu 🌟</p>
    </div>
  </div>

  <!-- 📚 FAKULTAS SECTION -->
  <section class="faculty-grid">

    <a href="{{ url('/fakultas/fst') }}" class="faculty-card">
      <img src="{{ asset('image/tech company-cuate.png') }}" alt="FST">
      <h3>Fakultas Sains dan Teknologi (FST)</h3>
      <ul>
        <li>Program Studi Matematika (S1)</li>
        <li>Sistem Informasi (S1)</li>
        <li>Program Studi Statistika (S1)</li>
        <li>Agribisnis (S1)</li>
        <li>Biologi</li>
        <li>Ilmu dan Teknologi Pangan (S1)</li>
        <li>Perencanaan Wilayah dan Kota (S1)</li>
        <li>Dains Data (S1)</li>
      </ul>
    </a>

    <a href="{{ url('/fakultas/fhisip') }}" class="faculty-card">
      <img src="{{ asset('image/fhisip.png') }}" alt="FHISIP">
      <h3>Fakultas Hukum, Ilmu Sosial & Ilmu Politik (FHISIP)</h3>
      <ul>
        <li>Perpajakan (D3)</li>
        <li>Kearsipan (D4)</li>
        <li>Ilmu Administrasi Negara (S1)</li>
        <li>Ilmu Administrasi Bisnis (S1)</li>
        <li>Ilmu Pemerintahan (S1)</li>
        <li>Ilmu Komunikasi (S1)</li>
        <li>Ilmu Perpustakaan (S1)</li>
        <li>Sosiologi</li>
        <li>Bahasa dan Sastra Inggris-Bidang Minat Penerjemah (S1)</li>
        <li>Ilmu Hukum (S1)</li>
        <li>Perpajakan (S1)</li>
      </ul>
    </a>

    <a href="{{ url('/fakultas/feb') }}" class="faculty-card">
      <img src="{{ asset('image/feb.png') }}" alt="FEB">
      <h3>Fakultas Ekonomi dan Bisnis (FEB)</h3>
      <ul>
        <li>Ekonomi Pembangunan (S1)</li>
        <li>Ekonomi Syariah (S1)</li>
        <li>Manajemen (S1)</li>
        <li>Akuntansi (S1)</li>
        <li>Akuntansi Keuangan Publik (S1)</li>
        <li>Pariwisata (S1)</li>
      </ul>
    </a>

    <a href="{{ url('/fakultas/fkip') }}" class="faculty-card">
      <img src="{{ asset('image/fkip.png') }}" alt="FKIP">
      <h3>Fakultas Keguruan dan Ilmu Pendidikan (FKIP)</h3>
      <ul>
        <li>Pendidikan Bahasa dan Sastra Indonesia (S1)</li>
        <li>Pendidikan Bahasa Inggris (S1)</li>
        <li>Pendidikan Matematika (S1)</li>
        <li>Pendidikan Biologi (S1)</li>
        <li>Pendidikan Fisika (S1)</li>
        <li>Pendidikan Kimia (S1)</li>
        <li>Pendidikan Pancasila & Kewarganegaraan (S1)</li>
        <li>Pendidikan Ekonomi (S1)</li>
        <li>Teknologi Pendidikan (S1)</li>
        <li>Pendidikan Guru Sekolah Dasar-In service (S1)</li>
        <li>Pendidikan Guru Sekolah Dasar-Pre service (S1)</li>
        <li>Pendidikan Guru Anak Usia Dini-In service (S1)</li>
        <li>Pendidikan Guru Anak Usia Dini-Pre service (S1)</li>
        <li>Pendidikan Agama Islam (S1)</li>
      </ul>
    </a>

  </section>

  <footer>
    &copy; {{ date('Y') }} SALUT Karawang | Universitas Terbuka
  </footer>

</body>
</html>
