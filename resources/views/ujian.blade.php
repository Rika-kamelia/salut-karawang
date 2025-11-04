<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Informasi Ujian | SALUT Karawang</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --blue:#003366;
      --soft-blue:#EAF6FF;
      --accent:#004a99;
      --muted:#6b7280;
      --card:#ffffff;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:'Poppins',sans-serif;
      background: linear-gradient(180deg, #E8F3FF 0%, #CDE4FF 100%);
      color:var(--blue);
      -webkit-font-smoothing:antialiased;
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
    .hero{
      position:relative;
      height:360px;
      background: url('{{ asset("image/Learning-cuate.png") }}') center/cover no-repeat;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    .hero::before{
      content:"";
      position:absolute; inset:0; background: rgba(0,0,0,0.35);
    }
    .hero-inner{
      position:relative; z-index:2; text-align:center; padding:0 20px; color:white; max-width:1000px;
    }
    .hero-inner h1{font-size:2.4rem; margin:0 0 10px; font-weight:700}
    .hero-inner p{margin:0; color:#f0f6ff; font-size:1.05rem; line-height:1.5}

    .container{max-width:1100px; margin:40px auto; padding:0 20px}

    .block{
      display:flex;
      gap:32px;
      align-items:center;
      padding:36px;
      background:var(--card);
      border-radius:18px;
      box-shadow:0 8px 24px rgba(2,6,23,0.06);
      margin-bottom:28px;
      overflow:hidden;
    }
    .block:nth-child(even){flex-direction:row-reverse; background:#f8fbff}
    .block-media{flex:0 0 44%; min-width:220px}
    .block-media img{width:100%; border-radius:12px; display:block}
    .block-body{flex:1}
    .block-body h2{margin:0 0 10px; color:var(--accent); font-size:1.35rem}
    .block-body p{margin:0 0 12px; color:#32424b; line-height:1.7}
    .block-body ul{margin:0; padding-left:0; list-style:none}
    .block-body li{background:#f5fbff; padding:10px 14px; margin:8px 0; border-left:4px solid var(--accent); border-radius:8px; color:#22333b}

    .small-note{font-size:0.9rem; color:var(--muted); margin-top:8px}
    .cta{display:inline-block; margin-top:14px; background:var(--blue); color:white; padding:10px 16px; text-decoration:none; border-radius:10px; font-weight:700}
    .cta:hover{background:#003a99}

    @media (max-width:900px){
      .block{flex-direction:column}
      .block:nth-child(even){flex-direction:column}
      .block-media{width:80%}
      .hero-inner h1{font-size:1.7rem}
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
      <a href="{{ url('/ujian') }}" style="color:#FFD43B">Ujian</a>
      <a href="{{ url('/tentang') }}">Tentang</a>
    </div>
  </nav>

  <header class="hero">
    <div class="hero-inner">
      <h1>Informasi Ujian & Pelaksanaan</h1>
      <p>Pelajari jenis ujian, tata cara pelaksanaan, dan panduan teknis Universitas Terbuka melalui SALUT Karawang.</p>
    </div>
  </header>

  <main class="container">
    <!-- Ujian Tatap Muka -->
    <article class="block">
      <div class="block-media">
        <img src="{{ asset('image/Exams-cuate.png') }}" alt="Ujian Tatap Muka">
      </div>
      <div class="block-body">
        <h2>Ujian Tatap Muka (UTM)</h2>
        <p>UTM merupakan ujian akhir semester yang diselenggarakan secara langsung di lokasi yang telah ditentukan oleh Universitas Terbuka. Ujian ini biasanya terdiri dari beberapa sesi dengan durasi tertentu untuk setiap mata kuliah.</p>
        <ul>
          <li>Pelaksanaan di lokasi ujian resmi sesuai wilayah registrasi mahasiswa.</li>
          <li>Format ujian berupa pilihan ganda dan/atau uraian tergantung pada mata kuliah.</li>
          <li>Mahasiswa wajib membawa KTP/KTM dan Kartu Ujian.</li>
        </ul>
        <p class="small-note">Pastikan untuk selalu mengecek jadwal dan lokasi ujian melalui laman resmi UTM wilayahmu.</p>
        <a class="cta" href="https://dashboard-jakarta.ut.ac.id/utm/" target="_blank">Cek Lokasi UTM</a>
      </div>
    </article>

            <!-- Ujian Online (UO) -->
    <article class="block">
      <div class="block-media">
        <img src="{{ asset('image/Digital presentation-amico.png') }}" alt="Ujian Online">
      </div>
      <div class="block-body">
        <h2>📡 Ujian Online (UO)</h2>
        <p>
          Ujian Online (UO) merupakan bentuk evaluasi berbasis komputer yang dilaksanakan secara daring, 
          namun tetap dilakukan <b>di kantor SALUT Karawang</b> dengan fasilitas lengkap seperti komputer, 
          jaringan internet stabil, serta pendampingan teknis dari staf SALUT.
        </p>
        <p>
          UO di SALUT Karawang memberikan kemudahan bagi mahasiswa Universitas Terbuka untuk 
          menyelesaikan ujian akhir semester dengan suasana yang nyaman dan kondusif. 
          Setiap sesi ujian dijadwalkan sesuai ketentuan resmi dari Universitas Terbuka.
        </p>
        <ul>
          <li>Pelaksanaan dilakukan langsung di kantor SALUT Karawang.</li>
          <li>Didampingi oleh staf yang siap membantu proses login dan teknis ujian.</li>
          <li>Format ujian mengikuti sistem komputer Universitas Terbuka.</li>
          <li>Mahasiswa wajib hadir tepat waktu sesuai jadwal dan membawa identitas diri.</li>
        </ul>
        <p class="small-note">
          Pastikan untuk memeriksa jadwal dan sesi ujian melalui pengumuman resmi UT atau informasi dari SALUT Karawang.
        </p>
        <a class="cta" href="https://dashboard-jakarta.ut.ac.id/ujianOnline" target="_blank">Lihat Jadwal UO</a>
      </div>
    </article>


    <!-- Take Home Exam -->
    <article class="block">
      <div class="block-media">
        <img src="{{ asset('image/Studying-cuate.png') }}" alt="Take Home Exam">
      </div>
      <div class="block-body">
        <h2>Take Home Exam (THE)</h2>
        <p>THE adalah bentuk ujian di mana mahasiswa mengunduh soal dari laman resmi, mengerjakan di rumah, dan mengunggah kembali hasilnya sesuai jadwal yang telah ditentukan. Sistem ini memudahkan mahasiswa dalam menyelesaikan ujian tanpa hadir di lokasi ujian.</p>
        <ul>
          <li>Ujian dilaksanakan secara daring sesuai periode UAS THE yang berlaku.</li>
          <li>Format soal umumnya berupa uraian yang dapat dikerjakan dengan tulisan tangan atau diketik.</li>
          <li>Mahasiswa wajib mengikuti ketentuan format dan batas waktu pengumpulan.</li>
        </ul>
        <p class="small-note">Baca panduan THE resmi untuk petunjuk teknis pengunduhan dan pengumpulan jawaban.</p>
        <a class="cta" href="https://the.ut.ac.id" target="_blank">Panduan THE (the.ut.ac.id)</a>
      </div>
    </article>

    <!-- Tutorial dan Tugas -->
    <article class="block">
      <div class="block-media">
        <img src="{{ asset('image/Curious-pana.png') }}" alt="Tutorial dan Tugas">
      </div>
      <div class="block-body">
        <h2>Tutorial dan Tugas Mata Kuliah</h2>
        <p>Selain ujian akhir, mahasiswa UT juga mendapatkan penilaian dari aktivitas tutorial dan tugas mata kuliah. Tutorial bisa dilakukan secara daring (Tuton) maupun tatap muka (TTM) untuk beberapa program tertentu seperti SIPAS Semi (PGSD).</p>
        <ul>
          <li><b>Tuton:</b> tutorial online asinkron untuk memperdalam pemahaman materi.</li>
          <li><b>TTM:</b> tutorial tatap muka bagi program tertentu seperti SIPAS Semi PGSD.</li>
          <li><b>Tugas:</b> bagian dari penilaian yang dikumpulkan secara berkala.</li>
          <li><b>TuWeb:</b> sesi webinar sinkron untuk pembahasan topik tertentu.</li>
        </ul>
        <p class="small-note">Cek jadwal dan panduan tutorial di laman resmi UT wilayah atau SALUT Karawang.</p>
        <a class="cta" href="https://majene.ut.ac.id/tutorialonline/" target="_blank">Info Tutorial Online (Tuton)</a>
      </div>
    </article>

  </main>

  <footer style="background:var(--blue); color:white; padding:20px; text-align:center">
    &copy; {{ date('Y') }} SALUT Karawang | Universitas Terbuka
  </footer>
</body>
</html>
