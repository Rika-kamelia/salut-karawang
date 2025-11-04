<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Kendala & Solusi Pembelajaran | SALUT Karawang</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

    :root{
      --blue-900:#003366;
      --blue-700:#0055cc;
      --blue-500:#004a99;
      --bg:#f0f6ff;
      --card:#ffffff;
      --muted:#6b8499;
      --radius-lg:20px;
      --radius-xl:25px;
      --shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:'Poppins',sans-serif;
      background:#f9fbff;
      color:var(--blue-900);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* NAVBAR */
    nav{
      background:var(--blue-900);
      padding:16px 6%;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      flex-wrap:wrap;
    }
    .nav-logo{ color:#fff; font-weight:700; font-size:1.15rem; text-decoration:none }
    .nav-links{ display:flex; gap:18px; align-items:center; flex-wrap:wrap }
    .nav-links a{ color:#fff; text-decoration:none; font-weight:500; font-size:0.95rem }
    .nav-links a:hover{ color:#ffd43b }
    .nav-logo .logo-img {
      height: 36px;          /* ukuran pas, nggak kegedean */
      width: auto;
      object-fit: contain;
      border-radius: 4px;
    }


    /* MAIN WRAPPER */
    .page {
      padding: 48px 5%;
      max-width: 1200px;
      margin: 0 auto 80px;
    }

    /* HEADING */
    .hero {
      display:flex;
      gap:30px;
      align-items:flex-start;
      margin-bottom:30px;
      flex-wrap:wrap;
      justify-content:center;
    }
    .hero-left{
      flex:1 1 360px;
      min-width:260px;
    }
    .hero-left h1{
      margin:0 0 12px;
      font-size:2rem;
      color:var(--blue-900);
    }
    .hero-left p{
      margin:0;
      color:var(--muted);
      line-height:1.7;
      max-width:650px;
    }

    /* VIDEO GRID */
    .video-grid{
      display:grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap:28px;
      align-items:start;
    }

    .video-card{
      background:var(--card);
      border-radius:var(--radius-lg);
      box-shadow:var(--shadow);
      padding:16px;
      display:flex;
      flex-direction:column;
      gap:12px;
      transition:transform .22s ease, box-shadow .22s ease;
    }
    .video-card:hover{
      transform:translateY(-6px);
      box-shadow:0 12px 30px rgba(0,0,0,0.12);
    }

    .video-card video{
      width:100%;
      max-height:320px;
      border-radius:12px;
      background:#000;
      object-fit:cover;
    }

    .video-title{
      margin:0;
      color:var(--blue-500);
      font-weight:600;
      font-size:0.98rem;
      text-align:center;
    }

    /* BUTTON */
    .actions{
      text-align:center;
      margin-top:30px;
    }
    .btn-exit{
      display:inline-block;
      background:var(--blue-900);
      color:#fff;
      padding:10px 24px;
      border-radius:10px;
      text-decoration:none;
      font-weight:700;
      transition:background .18s ease, transform .12s ease;
    }
    .btn-exit:hover{ background:var(--blue-700); transform:translateY(-2px) }

    /* FOOTER */
    footer{
      text-align:center;
      padding:22px 6%;
      background:var(--blue-900);
      color:#fff;
      border-top-left-radius:20px;
      border-top-right-radius:20px;
      margin-top:48px;
    }

    /* RESPONSIVE */
    @media (max-width: 900px){
      .video-grid{ grid-template-columns: 1fr; gap:18px }
      .hero{ text-align:center; }
      .hero-left{ order:0 }
      .page{ padding:28px 6% }
    }

    @media (max-width:420px){
      .hero-left h1{ font-size:1.4rem }
      .video-card video{ max-height:220px }
    }

    /* minor helper to keep video controls visible on small screens */
    video::-webkit-media-controls-panel { background: rgba(0,0,0,0.6); }
  </style>
</head>
<body>

  <!-- NAV -->
  <nav>
    <a href="{{ url('/') }}" class="nav-logo">
  <img src="{{ asset('image/logo.png') }}" alt="Logo UT" class="logo-img">
  SALUT Karawang
</a>
    <div class="nav-links" aria-hidden="false">
      <a href="{{ url('/tanya-salut') }}">Tanya</a>
      <a href="{{ url('/pendaftaran') }}">Pendaftaran</a>
      <a href="{{ url('/jurusan') }}">Jurusan</a>
      <a href="{{ url('/pembelajaran') }}">Pembelajaran</a>
      <a href="{{ url('/kendala') }}" style="color:#ffd43b">Kendala</a>
      <a href="{{ url('/biaya') }}">Biaya</a>
      <a href="{{ url('/ujian') }}">Ujian</a>
      <a href="{{ url('/tentang') }}">Tentang</a>
    </div>
  </nav>

  <!-- PAGE -->
  <main class="page" role="main">
    <section class="hero" aria-labelledby="kendala-title">
      <div class="hero-left">
        <h1 id="kendala-title">Kendala & Solusi Pembelajaran</h1>
        <p>
          Dalam pembelajaran jarak jauh, mahasiswa kadang menemui kendala teknis dan non-teknis.
          Di bawah ini ada beberapa video singkat yang menjelaskan kendala umum dan solusinya agar proses belajar tetap lancar.
        </p>
      </div>
    </section>

    <!-- VIDEO GRID: 2 per baris di desktop, 1 per baris di mobile -->
    <section aria-label="Daftar video kendala" class="video-grid">
      <article class="video-card" aria-labelledby="v1-title">
        <video controls preload="metadata" poster="">
          <source src="{{ asset('video/video1.mp4') }}" type="video/mp4">
          Browser tidak mendukung video.
        </video>
        <h3 id="v1-title" class="video-title">Tutorial Reset Password E-Learning</h3>
      </article>

      <article class="video-card" aria-labelledby="v2-title">
        <video controls preload="metadata" poster="">
          <source src="{{ asset('video/video2.mp4') }}" type="video/mp4">
          Browser tidak mendukung video.
        </video>
        <h3 id="v2-title" class="video-title">Tips Belajar TUTON</h3>
      </article>

      <article class="video-card" aria-labelledby="v3-title">
        <video controls preload="metadata" poster="">
          <source src="{{ asset('video/video3.mp4') }}" type="video/mp4">
          Browser tidak mendukung video.
        </video>
        <h3 id="v3-title" class="video-title">Tutorial Masuk Silayar</h3>
      </article>

      <article class="video-card" aria-labelledby="v4-title">
        <video controls preload="metadata" poster="">
          <source src="{{ asset('video/video4.mp4') }}" type="video/mp4">
          Browser tidak mendukung video.
        </video>
        <h3 id="v4-title" class="video-title">Tutorial Masuk BA Interaktif</h3>
      </article>

      <!-- tambahkan sampai 6 video sesuai kebutuhan -->
      <article class="video-card" aria-labelledby="v5-title">
        <video controls preload="metadata" poster="">
          <source src="{{ asset('video/video5.mp4') }}" type="video/mp4">
          Browser tidak mendukung video.
        </video>
        <h3 id="v5-title" class="video-title">Tutorial Login My UT dan TUTON menggunakan HP</h3>
      </article>
      <!-- 🔒 FITUR KHUSUS MAHASISWA SALUT -->
<section style="margin-top:50px; background:#fff; padding:25px; border-radius:20px; box-shadow:0 6px 20px rgba(0,0,0,0.08);">
  <h2 style="color:var(--blue-900); margin-bottom:10px;">🔒 Fitur Khusus Mahasiswa SALUT</h2>
  <p style="color:var(--muted);">Masukkan kode akses untuk membuka menu pengajuan pindah UO atau UTM.</p>

  <input type="password" id="kodeAkses" placeholder="Masukkan kode akses" style="padding:10px; border:1px solid #ccc; border-radius:8px; width:250px; margin-top:10px;">
  <button onclick="verifikasiKode()" style="background:var(--blue-900); color:white; padding:10px 18px; border:none; border-radius:8px; cursor:pointer; margin-left:8px;">Masuk</button>

  <div id="menuMahasiswa" style="display:none; margin-top:25px;">
    <h3 style="color:var(--blue-900); margin-bottom:8px;">📋 Menu Pengajuan</h3>
    <p style="color:var(--muted); margin-bottom:20px;">Silakan pilih jenis pengajuan yang ingin dilakukan:</p>

    <div style="display:flex; flex-wrap:wrap; gap:15px;">
      <button onclick="tampilkanForm('uo')" class="btn-sub">🔁 Pindah UO</button>
      <button onclick="tampilkanForm('utm')" class="btn-sub">🎓 Pindah UTM</button>
    </div>

    <!-- FORM UO -->
    <div id="formUO" style="display:none; margin-top:20px;">
      <h4>🔁 Pengajuan Pindah UO</h4>
      <p>Jika kamu ingin mengajukan pindah Unit Operasional (UO), silakan isi formulir berikut:</p>
      <a href="https://docs.google.com/forms/d/e/1FAIpQLScMGqlkkA7Ktz8xoKWxAAQnHtad4FrKNZrwcKWV9TjFQjEhIQ/viewform?usp=publish-editorC" target="_blank" class="btn-link">Isi Formulir Pindah UO</a>
    </div>

    <!-- FORM UTM -->
    <div id="formUTM" style="display:none; margin-top:20px;">
      <h4>🎓 Pengajuan Pindah UTM</h4>
      <p>Jika kamu ingin mengajukan pindah Universitas Terbuka Mitra (UTM), silakan isi formulir berikut:</p>
      <a href="https://docs.google.com/forms/d/e/1FAIpQLSfj95YtBiRsxl6PbiSPooPc6O40NxRL4VqTnFtZjPE0gwLv3A/viewform?usp=dialog" target="_blank" class="btn-link">Isi Formulir Pindah UTM</a>
    </div>
  </div>
</section>

<style>
  .btn-sub {
    background: var(--blue-500);
    color: white;
    border: none;
    border-radius: 6px;
    padding: 10px 14px;
    cursor: pointer;
    font-weight: 500;
  }
  .btn-sub:hover {
    background: var(--blue-700);
  }
  .btn-link {
    display:inline-block;
    background: #38ada9;
    color:#fff;
    padding:8px 12px;
    border-radius:5px;
    text-decoration:none;
    font-weight:500;
  }
  .btn-link:hover {
    background:#079992;
  }
</style>

<script>
  function verifikasiKode() {
    const kode = document.getElementById("kodeAkses").value.trim();
    const aksesBenar = "SALUT2025"; // Ganti dengan kode akses kamu
    if (kode === aksesBenar) {
      document.getElementById("menuMahasiswa").style.display = "block";
      alert("Akses diterima ✅");
    } else {
      alert("Kode akses salah ❌");
    }
  }

  function tampilkanForm(jenis) {
    document.getElementById("formUO").style.display = (jenis === 'uo') ? "block" : "none";
    document.getElementById("formUTM").style.display = (jenis === 'utm') ? "block" : "none";
  }
</script>



    <div class="actions">
      <a href="{{ url('/keluar') }}" class="btn-exit" role="button">Keluar</a>
    </div>
  </main>

  <footer>
    &copy; {{ date('Y') }} SALUT Karawang | Universitas Terbuka
  </footer>

</body>
</html>
