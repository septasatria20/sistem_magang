<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan Magang - Sistem Magang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background-color: #2c3e50; color: white; padding: 20px 0; }
        .sidebar h2 { text-align: center; padding: 20px; border-bottom: 1px solid #34495e; margin-bottom: 20px; }
        .sidebar ul { list-style: none; }
        .sidebar ul li a { display: block; color: white; text-decoration: none; padding: 15px 20px; transition: background 0.3s; }
        .sidebar ul li a:hover { background-color: #34495e; }
        .main-content { flex: 1; padding: 30px; background-color: #f5f5f5; }
        .header { background-color: white; padding: 20px; margin-bottom: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .header h1 { color: #333; font-size: 24px; }
        .back-btn { padding: 10px 20px; background-color: #95a5a6; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .content { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .lowongan-card { border: 1px solid #ddd; padding: 20px; border-radius: 8px; margin-bottom: 20px; background: #f9f9f9; }
        .lowongan-card h3 { color: #333; margin-bottom: 10px; }
        .lowongan-card p { color: #666; margin: 5px 0; }
        .lowongan-card .dept { color: #4CAF50; font-weight: bold; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Sistem Magang</h2>
        <ul>
            <li><a href="{{ route('guest.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('guest.lowongan') }}">Lihat Lowongan</a></li>
            <li><a href="{{ route('guest.daftar.create') }}">Daftar Magang</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Lowongan Magang</h1>
            <a href="{{ route('login.show') }}" class="back-btn">Kembali ke Login</a>
        </div>
        
        <div class="content">
            <h2 style="margin-bottom: 20px;">Daftar Lowongan Tersedia</h2>
            
            @foreach($lowongans as $lowongan)
            <div class="lowongan-card">
                <h3>{{ $lowongan->posisi }}</h3>
                <p class="dept">Departemen: {{ $lowongan->department->name }}</p>
                <p><strong>Quota:</strong> {{ $lowongan->quota }} orang</p>
                <p><strong>Deskripsi:</strong></p>
                <p>{{ $lowongan->deskripsi ?? 'Tidak ada deskripsi' }}</p> 
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>
