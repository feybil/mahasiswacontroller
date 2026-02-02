<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2E5090;
            border-bottom: 3px solid #2E5090;
            padding-bottom: 10px;
        }
        .info {
            margin: 15px 0;
            font-size: 18px;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Data Mahasiswa</h1>
        <div class="info">
            <span class="label">Nama:</span> {{ $nama }}
        </div>
        <div class="info">
            <span class="label">NIM:</span> {{ $nim }}
        </div>
        <div class="info">
            <span class="label">Jurusan:</span> {{ $jurusan }}
        </div>
    </div>
</body>
</html>