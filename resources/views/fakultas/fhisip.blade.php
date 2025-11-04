@section('content')
<style>
  body {
    background: #f0f4fa;
  }

  .faculty-detail {
    position: relative;
    max-width: 1000px;
    margin: 60px auto;
    background: white;
    padding: 50px 60px;
    border-radius: 25px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    font-family: 'Poppins', sans-serif;
    line-height: 1.8;
    color: #333;
    overflow: hidden;
  }

  /* Ornamen biru pojok kiri atas & kanan bawah */
  .faculty-detail::before,
  .faculty-detail::after {
    content: '';
    position: absolute;
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, #004a99, #007bff);
    opacity: 0.15;
    z-index: 0;
  }

  .faculty-detail::before {
    top: 0;
    left: 0;
    border-radius: 0 0 100% 0;
  }

  .faculty-detail::after {
    bottom: 0;
    right: 0;
    border-radius: 100% 0 0 0;
  }

  h1 {
    color: #003366;
    text-align: center;
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 15px;
    position: relative;
    z-index: 1;
  }

  .subtitle {
    text-align: center;
    color: #555;
    font-size: 1rem;
    margin-bottom: 30px;
    position: relative;
    z-index: 1;
  }

  .faculty-detail p {
    text-align: justify;
    font-size: 1.05rem;
    color: #444;
    margin-bottom: 30px;
    position: relative;
    z-index: 1;
  }

  h2 {
    color: #004a99;
    font-size: 1.5rem;
    margin-top: 35px;
    margin-bottom: 15px;
    position: relative;
    z-index: 1;
  }

  h2::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background: #004a99;
    border-radius: 2px;
    margin-top: 5px;
  }

  ul {
    list-style: none;
    padding: 0;
    position: relative;
    z-index: 1;
  }

  li {
    background: #f9fbff;
    border-left: 5px solid #004a99;
    margin-bottom: 18px;
    padding: 15px 20px;
    border-radius: 10px;
    transition: all 0.3s ease;
  }

  li:hover {
    background: #eaf1ff;
    transform: translateY(-2px);
  }

  b {
    color: #003366;
  }

  i {
    color: #666;
  }

  .back-btn {
    display: inline-block;
    background: #004a99;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 8px;
    margin-top: 30px;
    transition: 0.3s;
    position: relative;
    z-index: 1;
  }

  .back-btn:hover {
    background: #FFD43B;
    color: #003366;
  }
</style>

<div class="faculty-detail">
  <h1>Fakultas Hukum, Ilmu Sosial, dan Ilmu Politik (FHISIP)</h1>
  <div class="subtitle">⚖️ Membentuk insan yang kritis, komunikatif, dan berintegritas</div>

  <p>
    Fakultas Hukum, Ilmu Sosial, dan Ilmu Politik (FHISIP) berfokus pada pengembangan sumber daya manusia yang 
    kritis, komunikatif, dan memiliki integritas tinggi dalam memahami dinamika sosial, hukum, dan pemerintahan. 
    Melalui pendekatan ilmiah dan praktis, FHISIP menyiapkan lulusan yang siap berperan aktif dalam masyarakat modern.
  </p>

  <h2>Program Studi dan Prospek Kerja</h2>
  <ul>
    <li><b>Ilmu Administrasi Negara (S1):</b> Fokus pada manajemen publik dan kebijakan pemerintahan.  
      <br><i>Prospek kerja:</i> ASN, konsultan kebijakan publik, staf pemerintah daerah.</li>

    <li><b>Ilmu Komunikasi (S1):</b> Mempelajari media, public relations, dan komunikasi digital.  
      <br><i>Prospek kerja:</i> Jurnalis, PR officer, digital marketer, content creator.</li>

    <li><b>Ilmu Pemerintahan (S1):</b> Memahami sistem politik dan administrasi negara.  
      <br><i>Prospek kerja:</i> Pegawai pemerintahan, staf DPRD, peneliti kebijakan.</li>

    <li><b>Ilmu Hukum (S1):</b> Mempelajari hukum perdata, pidana, dan tata negara.  
      <br><i>Prospek kerja:</i> Advokat, jaksa, hakim, legal officer, konsultan hukum.</li>

    <li><b>Ilmu Perpustakaan (S1):</b> Fokus pada manajemen informasi dan arsip digital.  
      <br><i>Prospek kerja:</i> Pustakawan digital, arsiparis, data curator.</li>

    <li><b>Kearsipan (D4):</b> Mengelola sistem dokumen dan arsip digital.  
      <br><i>Prospek kerja:</i> Arsiparis, staf administrasi, document controller.</li>

    <li><b>Bahasa dan Sastra Inggris (S1):</b> Fokus pada penerjemahan dan komunikasi lintas budaya.  
      <br><i>Prospek kerja:</i> Translator, interpreter, editor, tenaga pengajar.</li>

    <li><b>Perpajakan (D3/S1):</b> Memahami regulasi dan akuntansi perpajakan.  
      <br><i>Prospek kerja:</i> Konsultan pajak, pegawai DJP, staf keuangan perusahaan.</li>
  </ul>

  <a href="{{ url('/jurusan') }}" class="back-btn">← Kembali ke Daftar Fakultas</a>
</div>

