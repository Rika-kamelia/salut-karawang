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

  /* --- pojok biru lembut sama seperti FHISIP --- */
  .faculty-detail::before,
  .faculty-detail::after {
    content: '';
    position: absolute;
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #004a99, #007bff);
    border-radius: 0 0 100% 0;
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
  }

  .back-btn:hover {
    background: #FFD43B;
    color: #003366;
  }
</style>

<div class="faculty-detail">
  <h1>Fakultas Sains dan Teknologi (FST)</h1>
  <p>
    Fakultas Sains dan Teknologi (FST) membekali mahasiswa dengan kemampuan berpikir logis, analitis, dan ilmiah untuk menghadapi tantangan era digital dan kemajuan teknologi.
    FST mengintegrasikan ilmu dasar dengan penerapan praktis di bidang sains dan teknologi modern.
  </p>

  <h2>Program Studi dan Prospek Kerja</h2>
  <ul>
    <li><b>Matematika (S1):</b> Mempelajari teori bilangan, analisis data, dan model matematika.  
      <br><i>Prospek kerja:</i> Data analyst, peneliti, pengajar, dan analis keuangan.</li>

    <li><b>Sistem Informasi (S1):</b> Fokus pada pengembangan sistem digital dan manajemen data.  
      <br><i>Prospek kerja:</i> System analyst, web developer, IT consultant, data engineer.</li>

    <li><b>Statistika (S1):</b> Menganalisis dan menafsirkan data untuk pengambilan keputusan.  
      <br><i>Prospek kerja:</i> Data scientist, statistician, market researcher, risk analyst.</li>

    <li><b>Agribisnis (S1):</b> Mempelajari ekonomi pertanian dan manajemen usaha tani.  
      <br><i>Prospek kerja:</i> Konsultan agribisnis, manajer produksi pertanian, wirausaha.</li>

    <li><b>Biologi (S1):</b> Memahami struktur, fungsi, dan interaksi makhluk hidup.  
      <br><i>Prospek kerja:</i> Peneliti bioteknologi, analis laboratorium, pengajar.</li>

    <li><b>Ilmu dan Teknologi Pangan (S1):</b> Fokus pada pengolahan, keamanan, dan mutu pangan.  
      <br><i>Prospek kerja:</i> Quality control, food technologist, R&D industri makanan.</li>

    <li><b>Perencanaan Wilayah dan Kota (S1):</b> Belajar menata ruang dan pembangunan berkelanjutan.  
      <br><i>Prospek kerja:</i> Urban planner, konsultan tata ruang, staf Bappeda.</li>

    <li><b>Data Sains (S1):</b> Mengolah data besar menggunakan kecerdasan buatan dan machine learning.  
      <br><i>Prospek kerja:</i> Data scientist, AI engineer, business intelligence analyst.</li>
  </ul>

  <a href="{{ url('/jurusan') }}" class="back-btn">← Kembali ke Daftar Fakultas</a>
</div>

