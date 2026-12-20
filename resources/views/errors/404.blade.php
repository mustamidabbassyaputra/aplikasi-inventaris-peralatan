
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            text-align: center;
            padding: 80px 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            max-width: 500px;
            margin: auto;
        }
        h1 {
            font-size: 70px;
            color: #dc3545;
            margin: 0;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #0d6efd;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>Halaman Tidak Ditemukan</h2>
        <p>Maaf, halaman atau data yang kamu cari tidak tersedia.</p>
        <a href="{{ route('equipments.index') }}">Kembali ke Daftar Peralatan</a>
    </div>
</body>
</html>
