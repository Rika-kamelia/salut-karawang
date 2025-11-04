<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pendaftaran | SALUT Karawang</title>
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
    
    .hero {
      position: relative;
      width: 100%;
      height: 450px;
      background: url('{{ asset('image/Students-cuate (1).png') }}') center center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
    }

    .hero-text {
      position: relative;
      color: white;
      text-align: center;
      z-index: 2;
      max-width: 800px;
      padding: 0 20px;
    }

    .hero-text h1 {
      font-size: 2.8rem;
      font-weight: 700;
    }

    .hero-text p {
      font-size: 1.2rem;
      margin-top: 10px;
    }

    .section {
      max-width: 1100px;
      margin: 60px auto;
      background: white;
      padding: 50px 60px;
      border-radius: 25px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      line-height: 1.8;
      color: #333;
    }

    h2 {
      color: #004a99;
      font-size: 1.5rem;
      margin-top: 35px;
      margin-bottom: 25px;
      position: relative;
      text-align: center;
    }

    h2::after {
      content: '';
      display: block;
      width: 60px;
      height: 4px;
      background: #004a99;
      border-radius: 2px;
      margin: 10px auto 0;
    }

    .zigzag {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 40px;
      align-items: center;
      margin-bottom: 60px;
    }

    .zigzag img {
      width: 100%;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .zigzag:nth-child(even) {
      direction: rtl;
      text-align: right;
    }

    .zigzag:nth-child(even) .text {
      direction: ltr;
    }

    ul {
      list-style: none;
      padding: 0;
    }

    li {
      background: #f9fbff;
      border-left: 5px solid #004a99;
      margin-bottom: 18px;
      padding: 15px 20px;
      border-radius: 10px;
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
      <a href="{{ url('/pendaftaran') }}" style="color:#FFD43B;">Pendaftaran</a>
      <a href="{{ url('/jurusan') }}">Jurusan</a>
      <a href="{{ url('/pembelajaran') }}">Pembelajaran</a>
      <a href="{{ url('/kendala') }}">Kendala</a>
      <a href="{{ url('/biaya') }}">Biaya</a>
      <a href="{{ url('/ujian') }}">Ujian</a>
      <a href="{{ url('/tentang') }}">Tentang</a>
    </div>
  </nav>

  <!-- 🎓 HERO -->
  <div class="hero">
    <div class="hero-text">
      <h1>Pendaftaran Mahasiswa Baru SALUT Karawang</h1>
      <p>Langkah mudah kuliah di Universitas Terbuka melalui Sentra Layanan UT Karawang</p>
    </div>
  </div>

  <section class="section">
    <!-- 📄 PENDAS/NON PENDAS -->
    <h2>🧾 Persyaratan Pendaftaran</h2>

    <div class="zigzag">
      <div class="text">
        <h3>📘 Pendas & Non Pendas (Ijazah SMA)</h3>
        <ul>
          <li>Ijazah legalisir cap basah</li>
          <li>KTP asli</li>
          <li>Foto soft file</li>
          <li>Materai Rp10.000 (2 lembar)</li>
        </ul>
      </div>
      <img src="{{ asset('image/Task-cuate.png') }}" alt="Persyaratan SMA">
    </div>

    <!-- 🎓 RPL -->
    <div class="zigzag">
      <div class="text">
        <h3>🎓 RPL / Alih Kredit (Ijazah S1 / D3)</h3>
        <ul>
          <li>Ijazah & Transkrip legalisir cap basah</li>
          <li>Foto soft file dan KTP asli</li>
          <li>Screenshot PDDIKTI atau surat keterangan</li>
          <li>SK Pengangkatan & SK Mengajar (jika PGSD)</li>
          <li>CV ditandatangani & dicap instansi</li>
        </ul>
      </div>
      <img src="{{ asset('image/Forms-cuate.png') }}" alt="Persyaratan RPL">
    </div>

    <!-- 💬 CARA BERGABUNG -->
    <h2>✨ Cara Bergabung Melalui SALUT Karawang</h2>
    <div class="zigzag">
      <div class="text">
        <ul>
          <li>1️⃣ Hubungi tim SALUT Karawang melalui WhatsApp atau datang langsung ke kantor kami.</li>
          <li>2️⃣ Kami bantu pandu langkah pendaftaran dan pengisian berkas.</li>
          <li>3️⃣ Serahkan dokumen & biaya pendaftaran ke kantor SALUT.</li>
          <li>4️⃣ Tim kami akan bantu sampai akun UT kamu aktif!</li>
        </ul>
        <a href="https://wa.me/6285133499418?text=Halo%20SALUT%20Karawang%2C%20saya%20ingin%20bergabung%20dan%20mendaftar%20kuliah%20UT%20melalui%20SALUT." target="_blank" class="btn">💬 Gabung via WhatsApp</a>
      </div>
      <img src="{{ asset('image/Students-cuate (1).png') }}" alt="Cara Bergabung">
    </div>

    <!-- 📍 LOKASI -->
    <h2>📍 Lokasi & Kontak</h2>
    <div class="zigzag">
      <div class="text">
        <ul>
          <li><b>Alamat:</b> <a href="https://maps.app.goo.gl/6amCkjjuPgoMZQHG7" target="_blank">Sentra Layanan Universitas Terbuka (SALUT Karawang)</a></li>
          <li><b>Email:</b> salutkarawang@gmail.com</li>
          <li><b>Telepon:</b> 0851-3349-9418</li>
          <li><b>Jam Layanan:</b> Senin–Sabtu, 09.00–16.00 WIB</li>
        </ul>
      </div>
      <img src="{{ asset('image/Location review-cuate.png') }}" alt="Lokasi">
    </div>

    <a href="#" class="btn">← Kembali ke Beranda</a>
  </section>

  <footer>
    &copy; 2025 SALUT Karawang | Universitas Terbuka
  </footer>
</body>
</html>
