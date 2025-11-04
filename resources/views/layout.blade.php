<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Website SALUT Karawang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }
        header {
            background: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        nav {
            background: #0056b3;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        main {
            padding: 20px;
        }

        /* Tombol Tanya SALUT */
        .tanya-salut-btn {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: linear-gradient(135deg, #007bff, #ffc107);
            color: white;
            font-size: 26px;
            text-decoration: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: 0.3s ease;
            z-index: 1000;
            animation: float 3s ease-in-out infinite;
        }

        .tanya-salut-btn:hover {
            transform: scale(1.1);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
    </style>
</head>
<body>
    <header>
        <h1>Website SALUT Karawang</h1>
    </header>
    <nav>
        <a href="/">Home</a>
        <a href="/jurusan">Jurusan</a>
        <a href="/jalur-masuk">Jalur Masuk</a>
        <a href="/biaya">Biaya</a>
        <a href="/pembelajaran">Pembelajaran</a>
        <a href="/ujian">Ujian</a>
        <a href="/pendaftaran">Pendaftaran Kuliah</a>
        <a href="/kendala">Kendala & Solusi</a>
        <a href="/tanya-salut">Tanya SALUT (Bot)</a>
        <a href="/tentang">Tentang Kami</a>
    </nav>
    <main>
        @yield('content')
    </main>

    <!-- Tombol Tanya SALUT -->
    <a href="/tanya-salut" class="tanya-salut-btn" title="Tanya SALUT">💬</a>
</body>
</html>
