<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang SALUT Karawang</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #f9fbff;
      color: #003366;
      overflow-x: hidden;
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

    /* === HERO SECTION === */
    .hero {
      background: linear-gradient(135deg, #BBDFFF, #E8F3FF);
      position: relative;
      text-align: center;
      padding: 0;
    }

    .hero img {
      width: 100%;
      max-height: 420px;
      object-fit: cover;
      border-bottom-left-radius: 40px;
      border-bottom-right-radius: 40px;
      filter: brightness(75%);
    }

    .hero-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      text-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
    }

    .hero-text h1 {
      font-size: 2.8rem;
      margin-bottom: 10px;
    }

    .hero-text p {
      font-size: 1.2rem;
    }

/* ABOUT SECTION */
.about-container {
  max-width: 1100px;
  margin: 60px auto;
  background: white;
  padding: 60px;
  border-radius: 25px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
}

.about {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 50px;
  flex-wrap: wrap;
  margin-bottom: 60px;
}

.about-text {
  flex: 1;
  text-align: justify; /* ✅ rata kiri-kanan */
}

.about-text h2 {
  font-size: 1.8rem;
  color: #003366;
  margin-bottom: 20px;
  text-align: center; /* judul tetap tengah */
}

.about-text p {
  font-size: 1.05rem;
  line-height: 1.9;
  color: #1b4b85;
  margin-bottom: 15px;
  text-align: justify; /* ✅ bikin paragraf rapi */
  text-justify: inter-word;
}

.about-img {
  flex: 1;
  display: flex;
  justify-content: center;
}

.about-img img {
  width: 100%;
  max-width: 420px;
  border-radius: 20px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
}

.about-img img:hover {
  transform: scale(1.03);
}

.about-card hr {
  margin: 50px 0;
  border: none;
  border-top: 2px solid #e2e8f0;
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .about {
    flex-direction: column;
    text-align: center;
    gap: 35px;
  }

  .about-text {
    text-align: justify;
    max-width: 90%;
    margin: 0 auto;
  }

  .about-img img {
    max-width: 85%;
  }
}

.video-tour-section {
  text-align: center;
  background: #f9fbff;
  padding: 60px 20px 40px;
  margin-top: 40px;
  border-radius: 20px;
}

.video-tour-section h2 {
  font-size: 1.8rem;
  font-weight: 700;
  color: #1a2b4c;
  margin-bottom: 10px;
}

.video-tour-section p {
  color: #555;
  margin-bottom: 25px;
  font-size: 1rem;
}

.video-wrapper {
  max-width: 900px;
  margin: 0 auto;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.video-wrapper video {
  width: 100%;
  height: auto;
  display: block;
  border-radius: 15px;
}

.benefit-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* 3 kartu di desktop */
  gap: 24px;
  justify-content: center;
  align-items: stretch;
}

/* Tablet (2 kolom) */
@media (max-width: 991px) {
  .benefit-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

/* HP (tetap 2 kolom, tapi dengan gap dan padding lebih kecil biar muat) */
@media (max-width: 600px) {
  .benefit-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }

  .benefit-card {
    padding: 16px;
  }

  .benefit-card h3 {
    font-size: 0.95rem;
  }

  .benefit-card p {
    font-size: 0.85rem;
  }
}

.benefit-card {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  padding: 24px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.benefit-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.benefit-card h3 {
  color: #003366;
  font-size: 1.1rem;
  margin-bottom: 10px;
}
.benefit-card p {
  color: #555;
  font-size: 0.95rem;
  line-height: 1.6;

.footer {
  background: #003366;
  color: white;
  text-align: center;
  padding: 20px;
  font-size: 0.9rem;
  position: relative;
  bottom: 0;
  width: 100%;
}



  </style>
</head>
<body>

  <!-- NAVBAR -->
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
      <a href="{{ url('/tentang') }}"style="color:#FFD43B;">Tentang</a>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero">
    <img src="{{ asset('image/salut1.png') }}" alt="SALUT Karawang">
    <div class="hero-text">
      <h1>Tentang SALUT Karawang</h1>
      <p>Akses Pendidikan Terbuka dan Fleksibel untuk Semua</p>
    </div>
  </section>

<!-- ABOUT SECTION -->
<section class="about-container">
  <div class="about-card">
    <div class="about">
      <div class="about-text">
        <h2>Sentra Layanan Universitas Terbuka (SALUT)</h2>
        <p>
          SALUT Karawang adalah pusat layanan resmi dari 
          <strong>Universitas Terbuka</strong> yang memberikan kemudahan akses pendidikan tinggi bagi masyarakat Karawang dan sekitarnya. 
          Kami menyediakan layanan pendaftaran, konsultasi akademik, dan dukungan pembelajaran jarak jauh yang fleksibel.
        </p>
        <p>
          Dengan visi untuk menghadirkan pendidikan tanpa batas, SALUT Karawang terus berinovasi memberikan pengalaman belajar yang berkualitas, efisien, dan sesuai dengan kebutuhan mahasiswa modern.
        </p>
      </div>
      <div class="about-img">
        <img src="{{ asset('image/salut-logo.png') }}" alt="Logo SALUT Karawang">
      </div>
    </div>

    <hr style="margin: 40px 0; border: none; border-top: 2px solid #e2e8f0;">

    <div class="about about-photo">
      <div class="about-text">
        <h2>Peresmian SALUT Karawang</h2>
        <p>
          Momen bersejarah peresmian SALUT Karawang menjadi langkah penting dalam memperluas akses pendidikan tinggi terbuka dan jarak jauh di wilayah Jawa Barat. 
          Acara ini dihadiri oleh perwakilan Universitas Terbuka serta pemerintah daerah, menandai komitmen bersama untuk mendukung pemerataan pendidikan.
        </p>
      </div>
      <div class="about-img">
        <img src="{{ asset('image/salut-peresmian.png') }}" alt="Peresmian SALUT Karawang">
      </div>
    </div>
  </div>
</section>

<!-- Bagian Benefit -->
<section class="benefit-section">
  <div style="max-width: 1000px; margin: 0 auto; text-align: center;">
    <h2 style="color:#003366; font-size:2rem; font-weight:700; margin-bottom:20px;">
      🌟 Benefit Bergabung dengan SALUT Karawang
    </h2>
    <p style="color:#444; font-size:1rem; line-height:1.6; margin-bottom:40px;">
      Menjadi mahasiswa Universitas Terbuka melalui SALUT Karawang memberikan banyak keuntungan
      untuk menunjang studi kamu, baik secara akademik maupun fleksibilitas belajar.
    </p>

    <div class="benefit-grid">
      <div class="benefit-card">
        <h3>📚 Belajar Fleksibel</h3>
        <p>Kamu bisa belajar kapan pun dan di mana pun dengan sistem kuliah jarak jauh berbasis digital.</p>
      </div>
      <div class="benefit-card">
        <h3>💼 Biaya Terjangkau</h3>
        <p>Biaya kuliah di Universitas Terbuka melalui SALUT relatif terjangkau dengan fasilitas dan benefit yang diberikan.</p>
      </div>
      <div class="benefit-card">
        <h3>🎓 Akreditasi Nasional</h3>
        <p>Universitas Terbuka berstatus negeri dan terakreditasi BAN-PT, ijazahnya diakui secara nasional.</p>
      </div>
      <div class="benefit-card">
        <h3>🤝 Layanan Dekat</h3>
        <p>Kamu bisa mendapatkan bantuan langsung di SALUT Karawang untuk pendaftaran, kendala akademik, dan administrasi.</p>
      </div>
      <div class="benefit-card">
        <h3>🌐 Akses Digital Lengkap</h3>
        <p>Dapatkan akses ke LMS, tutorial online, e-modul, serta aplikasi mahasiswa UT dengan mudah.</p>
      </div>
      <div class="benefit-card">
        <h3>🏆 Komunitas Mahasiswa Aktif</h3>
        <p>Bergabung dengan komunitas mahasiswa aktif SALUT Karawang yang saling mendukung dalam proses belajar.</p>
      </div>
    </div>
  </div>
</section>


<!-- Video Tour SALUT Karawang -->
<section class="video-tour-section">
  <h2>🎥 Video Tour Menuju SALUT Karawang</h2>
  <p>Yuk lihat perjalanan menuju SALUT Karawang dan lihat suasana sekitarnya!</p>

  <div class="video-wrapper">
    <video width="600" controls class="rounded shadow mt-3">
      <source src="{{ asset('video/OTW-SALUT.mp4') }}" type="video/mp4">
      Browser kamu tidak mendukung video HTML5.
    </video>
  </div>
</section>



<section style="background-color: #cbe3fa; padding: 60px 20px;">
  <div style="
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      max-width: 1100px;
      margin: 0 auto;
      gap: 30px;
    ">
    
    <!-- Kolom kiri: Alamat & kontak -->
    <div style="flex: 1 1 400px; text-align: left; min-width: 300px;">
      <h2 style="font-weight: 700; color: #0a3d62; font-size: 1.8rem; margin-bottom: 10px;">
        📍 Lokasi & Kontak
      </h2>
      <p style="color: #2d3436; line-height: 1.6;">
        Ruko Broadway Block III No. 22, Jln. Galuh Mas Raya,<br>
        Sukaharja, Telukjambe Timur, Kabupaten Karawang, Jawa Barat
      </p>
      <p style="color: #2d3436; margin-top: 10px;">
        📞 0851-3349-9418<br>
        ✉️ salutkarawang@gmail.com
      </p>
    </div>

    <!-- Kolom kanan: Map responsif -->
    <div style="flex: 1 1 500px; min-width: 320px;">
      <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.559103616045!2d107.2969190747539!3d-6.942795667998588!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6923f0f1234567%3A0xabcdef123456789!2sSALUT%20Karawang!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
          width="100%"
          height="100%"
          style="border:0; position:absolute; top:0; left:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </div>
</section>

  <footer style="background:#003366; color:white; padding:20px; text-align:center; font-size:0.9rem;">
  &copy; {{ date('Y') }} SALUT Karawang | Universitas Terbuka
</footer>

  <script>
    function toggleMenu() {
      document.querySelector('.nav-links').classList.toggle('active');
    }
  </script>
</body>
</html>
