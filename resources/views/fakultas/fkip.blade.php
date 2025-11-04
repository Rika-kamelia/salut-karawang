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
  <h1>Fakultas Keguruan dan Ilmu Pendidikan (FKIP)</h1>
  <p>
    Fakultas Keguruan dan Ilmu Pendidikan (FKIP) Universitas Terbuka berkomitmen mencetak tenaga pendidik profesional, inovatif, dan berkarakter. 
    Melalui pendekatan pembelajaran jarak jauh yang fleksibel, FKIP memberikan kesempatan bagi siapa pun yang ingin berkontribusi di dunia pendidikan Indonesia.
  </p>

  <h2>Program Studi dan Prospek Kerja</h2>
  <ul>
    <li><b>Pendidikan Bahasa dan Sastra Indonesia (S1):</b> Mempelajari linguistik, sastra, dan pedagogi bahasa Indonesia.  
      <br><i>Prospek kerja:</i> Guru Bahasa Indonesia, editor, penulis, peneliti bahasa.</li>

    <li><b>Pendidikan Bahasa Inggris (S1):</b> Fokus pada penguasaan bahasa Inggris dan metodologi pengajarannya.  
      <br><i>Prospek kerja:</i> Guru Bahasa Inggris, penerjemah, content writer, tutor bahasa.</li>

    <li><b>Pendidikan Matematika (S1):</b> Mengembangkan kemampuan berpikir logis dan analitis dalam bidang matematika.  
      <br><i>Prospek kerja:</i> Guru Matematika, analis data pendidikan, penulis buku ajar.</li>

    <li><b>Pendidikan Biologi (S1):</b> Menyelami ilmu biologi serta strategi pembelajarannya di sekolah.  
      <br><i>Prospek kerja:</i> Guru Biologi, laboran, peneliti pendidikan sains.</li>

    <li><b>Pendidikan Fisika (S1):</b> Fokus pada konsep dan eksperimen fisika serta penerapannya dalam pendidikan.  
      <br><i>Prospek kerja:</i> Guru Fisika, teknisi laboratorium, penulis modul sains.</li>

    <li><b>Pendidikan Kimia (S1):</b> Mempelajari kimia murni dan terapan dengan pendekatan pedagogik.  
      <br><i>Prospek kerja:</i> Guru Kimia, analis laboratorium, pengembang kurikulum sains.</li>

    <li><b>Pendidikan Pancasila & Kewarganegaraan (S1):</b> Mengkaji nilai-nilai kebangsaan, konstitusi, dan demokrasi.  
      <br><i>Prospek kerja:</i> Guru PPKn, peneliti sosial, fasilitator pendidikan karakter.</li>

    <li><b>Pendidikan Ekonomi (S1):</b> Menggabungkan ilmu ekonomi dan strategi pembelajaran ekonomi.  
      <br><i>Prospek kerja:</i> Guru Ekonomi, wirausaha pendidikan, pengembang media belajar ekonomi.</li>

    <li><b>Teknologi Pendidikan (S1):</b> Fokus pada inovasi teknologi dalam dunia pembelajaran.  
      <br><i>Prospek kerja:</i> Desainer instruksional, pengembang media pembelajaran, e-learning specialist.</li>

    <li><b>Pendidikan Guru Sekolah Dasar – In Service (S1):</b> Program bagi guru SD yang sudah mengajar.  
      <br><i>Prospek kerja:</i> Guru SD profesional, pengembang bahan ajar SD.</li>

    <li><b>Pendidikan Guru Sekolah Dasar – Pre Service (S1):</b> Program untuk calon guru SD.  
      <br><i>Prospek kerja:</i> Guru SD, instruktur pelatihan dasar pendidikan.</li>

    <li><b>Pendidikan Guru Anak Usia Dini – In Service (S1):</b> Bagi guru PAUD aktif yang ingin meningkatkan kompetensi.  
      <br><i>Prospek kerja:</i> Guru PAUD, konsultan pendidikan anak usia dini.</li>

    <li><b>Pendidikan Guru Anak Usia Dini – Pre Service (S1):</b> Untuk calon pendidik PAUD yang ingin terjun ke dunia anak usia dini.  
      <br><i>Prospek kerja:</i> Guru TK/PAUD, perancang kegiatan belajar anak.</li>

    <li><b>Pendidikan Agama Islam (S1):</b> Mempelajari pendidikan Islam dan strategi pengajaran berbasis nilai.  
      <br><i>Prospek kerja:</i> Guru PAI, penyuluh agama, penulis buku pendidikan Islam.</li>
  </ul>

  <a href="{{ url('/jurusan') }}" class="back-btn">← Kembali ke Daftar Fakultas</a>
</div>
