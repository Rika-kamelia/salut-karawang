<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selamat Datang di SALUT Karawang</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #E8F3FF 0%, #BBDFFF 100%);
      color: #003366;
      overflow-x: hidden;
      scroll-behavior: smooth;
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

    /* HERO SECTION */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      min-height: 100vh;
      padding: 0 8%;
      position: relative;
    }

    .hero-text {
      max-width: 550px;
      z-index: 2;
    }

    h1 {
      font-size: 2.8rem;
      font-weight: 700;
      color: #003366;
      margin-bottom: 0.5rem;
    }

    p {
      font-size: 1.1rem;
      line-height: 1.6;
      color: #004a99;
    }

    .btn-start {
      display: inline-block;
      margin-top: 25px;
      padding: 12px 28px;
      background-color: #FFD43B;
      color: #003366;
      font-weight: 600;
      border-radius: 30px;
      text-decoration: none;
      transition: 0.3s ease;
      box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    .btn-start:hover {
      background-color: #ffea80;
      transform: translateY(-2px);
    }

    .hero-image {
      position: relative;
      width: 50%;
      display: flex;
      justify-content: center;
    }

    .hero-image img {
      width: 110%;
      max-width: 600px;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    /* FITUR */
    .features {
      background: white;
      padding: 80px 8%;
      text-align: center;
    }

    .features h2 {
      font-size: 2rem;
      color: #003366;
      margin-bottom: 40px;
      font-weight: 700;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }

    .feature-card {
      background: #F0F6FF;
      padding: 30px 20px;
      border-radius: 20px;
      transition: 0.3s ease;
      box-shadow: 0 5px 10px rgba(0, 0, 0, 0.05);
      text-decoration: none;
      color: inherit;
    }

    .feature-card:hover {
      transform: translateY(-5px);
      background: #E1EEFF;
    }

    .feature-card img {
  width: 120px;
  max-width: 100%;
  margin-bottom: 15px;
  transition: 0.3s;
    }

.feature-card:hover img {
  transform: scale(1.05);
}


    .feature-card h3 {
      font-size: 1.2rem;
      color: #003366;
      margin-bottom: 10px;
    }

    .feature-card p {
      font-size: 0.95rem;
      color: #004a99;
      line-height: 1.5;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: #003366;
      color: white;
      font-size: 0.9rem;
    }

    @media (max-width: 900px) {
      nav {
        flex-direction: column;
        align-items: flex-start; /* biar tetap kiri di layar kecil */
        padding: 12px 5%;
      }

      .nav-links {
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 5px;
      }

      .hero {
        flex-direction: column;
        text-align: center;
      }

      .hero-image {
        margin-top: 30px;
        width: 85%;
      }

      .hero-image img {
        max-width: 380px;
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
    <a href="{{ url('/pembelajaran') }}">Pembelajaran</a>
    <a href="{{ url('/kendala') }}">Kendala</a>
    <a href="{{ url('/biaya') }}">Biaya</a>
    <a href="{{ url('/ujian') }}">Ujian</a>
    <a href="{{ url('/tentang') }}">Tentang</a>
  </div>
</nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-text">
      <h1>Selamat Datang di SALUT Karawang 🎓</h1>
      <p>Sentra Layanan Universitas Terbuka — Pendidikan Jarak Jauh untuk Semua</p>
      <a href="#fitur" class="btn-start">Jelajahi Fitur SALUT 💬</a>
    </div>

    <div class="hero-image">
      <img src="{{ asset('image/Graduation-cuate.png') }}" alt="Mahasiswa Universitas Terbuka">
    </div>
  </section>

<!-- FITUR-FITUR -->
<section id="fitur" class="features">
  <h2>YUK!!! Jelajahi Kami</h2>
  <div class="feature-grid">

    <a href="{{ url('/tanya-salut') }}" class="feature-card">
      <img src="{{ asset('image/Curious-pana.png') }}" alt="Tanya Salut">
      <h3>Tanya Salut 🤖</h3>
      <p>Chatbot pintar untuk menjawab pertanyaan seputar layanan mahasiswa Universitas Terbuka.</p>
    </a>

    <a href="{{ url('/pendaftaran') }}" class="feature-card">
      <img src="{{ asset('image/Task-cuate.png') }}" alt="Pendaftaran">
      <h3>Pendaftaran Mahasiswa 📝</h3>
      <p>Informasi lengkap dan panduan cara mendaftar di Universitas Terbuka SALUT Karawang.</p>
    </a>

    <a href="{{ url('/jurusan') }}" class="feature-card">
      <img src="{{ asset('image/girl on graduation-cuate.png') }}" alt="Jurusan">
      <h3>Program & Jurusan 🎓</h3>
      <p>Lihat daftar jurusan dan program studi yang tersedia di Universitas Terbuka.</p>
    </a>

    <a href="{{ url('/pembelajaran') }}" class="feature-card">
      <img src="{{ asset('image/Learning-cuate.png') }}" alt="Pembelajaran">
      <h3>Pembelajaran Online 💻</h3>
      <p>Pelajari sistem pembelajaran jarak jauh yang fleksibel dan interaktif.</p>
    </a>

    <a href="{{ url('/kendala') }}" class="feature-card">
      <img src="{{ asset('image/QA engineers-cuate.png') }}" alt="Kendala">
      <h3>Kendala & Solusi ⚙️</h3>
      <p>Temukan solusi atas permasalahan umum yang sering dihadapi mahasiswa.</p>
    </a>

    <a href="{{ url('/biaya') }}" class="feature-card">
      <img src="{{ asset('image/Coins-amico.png') }}" alt="Biaya">
      <h3>Informasi Biaya 💰</h3>
      <p>Rincian biaya kuliah dan pembayaran mahasiswa Universitas Terbuka.</p>
    </a>

    <a href="{{ url('/ujian') }}" class="feature-card">
      <img src="{{ asset('image/Exams-cuate.png') }}" alt="Ujian">
      <h3>Informasi Ujian 🧾</h3>
      <p>Jadwal dan panduan pelaksanaan ujian Universitas Terbuka.</p>
    </a>

    <a href="{{ url('/tentang') }}" class="feature-card">
      <img src="{{ asset('image/About us page-pana.png') }}" alt="Tentang">
      <h3>Tentang SALUT ℹ️</h3>
      <p>Pelajari lebih lanjut tentang Sentra Layanan Universitas Terbuka Karawang.</p>
    </a>

  </div>
</section>

  <footer>
    &copy; {{ date('Y') }} SALUT Karawang | Universitas Terbuka
  </footer>
</body>
</html>
