<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kode Akses Mahasiswa | SALUT Karawang</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #003366, #004b99);
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .akses-box {
      background: #ffffff;
      color: #003366;
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      text-align: center;
      max-width: 400px;
      width: 100%;
    }

    .akses-box h2 {
      margin-bottom: 15px;
      color: #003366;
    }

    .akses-box input {
      width: 100%;
      padding: 10px 15px;
      border-radius: 10px;
      border: 1px solid #ccc;
      margin: 15px 0;
      font-size: 1rem;
    }

    .akses-box button {
      background: #003366;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }

    .akses-box button:hover {
      background: #002244;
    }

    .akses-box a {
      display: inline-block;
      margin-top: 15px;
      color: #004b99;
      text-decoration: none;
      font-size: 0.9rem;
    }

    .akses-box a:hover {
      text-decoration: underline;
    }

    .error {
      color: red;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="akses-box">
    <h2>Masukkan Kode Akses</h2>
    <p>Halaman ini hanya untuk mahasiswa SALUT Karawang.</p>

    @if (session('error'))
      <p class="error">{{ session('error') }}</p>
    @endif

    <form method="POST" action="/akses">
      @csrf
      <input type="password" name="kode" placeholder="Masukkan kode akses..." required>
      <button type="submit">Masuk</button>
    </form>

    <a href="{{ url('/') }}">← Kembali ke Beranda</a>
  </div>
</body>
</html>
