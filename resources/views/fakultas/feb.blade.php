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

  /* --- Dekorasi biru di pojok kiri atas dan kanan bawah --- */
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
  <h1>Fakultas Ekonomi dan Bisnis (FEB)</h1>
  <p>
    Fakultas Ekonomi dan Bisnis (FEB) membentuk lulusan yang adaptif terhadap perubahan ekonomi global dengan kemampuan analitis dan manajerial di bidang bisnis, keuangan, serta kewirausahaan. 
    FEB berkomitmen mencetak generasi profesional yang berintegritas dan siap bersaing di dunia kerja maupun dunia usaha.
  </p>

  <h2>Program Studi dan Prospek Kerja</h2>
  <ul>
    <li><b>Manajemen (S1):</b> Mempelajari strategi bisnis, SDM, dan pemasaran.  
      <br><i>Prospek kerja:</i> Manajer, konsultan bisnis, entrepreneur.</li>

    <li><b>Akuntansi (S1):</b> Mempelajari pencatatan, audit, dan laporan keuangan.  
      <br><i>Prospek kerja:</i> Akuntan publik, auditor, staf keuangan.</li>

    <li><b>Akuntansi Keuangan Publik (S1):</b> Fokus pada akuntansi pemerintahan dan lembaga publik.  
      <br><i>Prospek kerja:</i> Auditor BPK, staf keuangan instansi pemerintah.</li>

    <li><b>Ekonomi Pembangunan (S1):</b> Menganalisis kebijakan ekonomi dan pembangunan nasional.  
      <br><i>Prospek kerja:</i> Ekonom, analis kebijakan, peneliti ekonomi.</li>

    <li><b>Ekonomi Syariah (S1):</b> Berfokus pada keuangan berbasis prinsip Islam.  
      <br><i>Prospek kerja:</i> Staf bank syariah, auditor syariah, konsultan halal.</li>

    <li><b>Pariwisata (S1):</b> Mempelajari manajemen destinasi dan pelayanan wisata.  
      <br><i>Prospek kerja:</i> Tour manager, event organizer, pelaku industri kreatif.</li>
  </ul>
  <a href="{{ url('/jurusan') }}" class="back-btn">← Kembali ke Daftar Fakultas</a>
</div>