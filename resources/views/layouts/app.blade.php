<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Inventaris</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #1a1a1a; color: #ffffff; margin: 0; padding: 40px; display: flex; flex-direction: column; align-items: center; }
        .container { width: 100%; max-width: 900px; background-color: #242424; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5); border: 1px solid #333333; box-sizing: border-box; }
        h1 { font-size: 24px; color: #ffffff; margin-bottom: 5px; }
        h2 { font-size: 16px; color: #94a3b8; margin-top: 0; font-weight: 400; }
        h3 { font-size: 18px; color: #e2e8f0; margin-bottom: 12px; }
        hr { border: 0; border-top: 1px solid #333333; margin: 20px 0; }

        .btn-tambah { display: inline-block; background-color: #16a34a; color: #ffffff; padding: 10px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px; margin-bottom: 20px; transition: background-color 0.2s; }
        .btn-tambah:hover { background-color: #15803d; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #1e1e1e; color: #cbd5e1; font-weight: 600; text-align: left; padding: 12px; font-size: 13px; border-bottom: 2px solid #333333; }
        td { padding: 12px; font-size: 14px; color: #e2e8f0; border-bottom: 1px solid #333333; }
        tr:hover td { background-color: #2c2c2c; }

        .btn-edit { color: #38bdf8; text-decoration: none; font-weight: 600; }
        .btn-hapus { color: #f87171; text-decoration: none; font-weight: 600; background: none; border: 0; padding: 0; cursor: pointer; font-family: 'Poppins', sans-serif; font-size: 14px; }
        .btn-edit:hover, .btn-hapus:hover { text-decoration: underline; }
        .separator { color: #475569; margin: 0 4px; }
        .inline { display: inline; }

        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; color: #cbd5e1; margin-bottom: 6px; font-weight: 600; }
        input[type="text"], textarea { width: 100%; padding: 10px 12px; border-radius: 6px; border: 1px solid #333333; background-color: #1a1a1a; color: #ffffff; font-family: 'Poppins', sans-serif; font-size: 14px; box-sizing: border-box; }
        .error-box, .sukses-box { padding: 12px 14px; border-radius: 6px; font-size: 13px; margin-bottom: 18px; }
        .error-box { background-color: rgba(248, 113, 113, 0.15); border: 1px solid #f87171; color: #fca5a5; }
        .sukses-box { background-color: rgba(22, 163, 74, 0.15); border: 1px solid #16a34a; color: #86efac; }
        .actions { display: flex; gap: 10px; align-items: center; margin-top: 20px; }
        .btn-simpan { background-color: #16a34a; color: #ffffff; padding: 10px 18px; border: none; border-radius: 6px; font-weight: 600; font-size: 14px; cursor: pointer; font-family: 'Poppins', sans-serif; }
        .btn-update { background-color: #0284c7; }
        .btn-kembali { color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 600; padding: 10px 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sistem Informasi Inventaris Gudang</h1>
        <h2>@yield('subtitle')</h2>
        <hr>
        @yield('content')
    </div>
</body>
</html>