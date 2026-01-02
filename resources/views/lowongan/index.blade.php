<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Lowongan - Sistem Magang</title>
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
        .logout-btn { padding: 10px 20px; background-color: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .content { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn:hover { background-color: #45a049; }
        .btn-danger { background-color: #e74c3c; }
        .btn-danger:hover { background-color: #c0392b; }
        .btn-warning { background-color: #f39c12; }
        .btn-warning:hover { background-color: #e67e22; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        table th { background-color: #f8f9fa; font-weight: bold; }
        .actions { display: flex; gap: 10px; }
        .success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Sistem Magang</h2>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.lowongan.index') }}">Kelola Lowongan</a></li>
            <li><a href="{{ route('admin.pendaftar.index') }}">Seleksi Pendaftar</a></li>
            <li><a href="{{ route('admin.laporan') }}">Laporan</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Kelola Lowongan</h1>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        
        <div class="content">
            <a href="{{ route('admin.lowongan.create') }}" class="btn">Tambah Lowongan</a>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Departemen</th>
                        <th>Posisi</th>
                        <th>Quota</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowongans as $lowongan)
                    <tr>
                        <td>{{ $lowongan->id }}</td>
                        <td>{{ $lowongan->department->name }}</td>
                        <td>{{ $lowongan->posisi }}</td>
                        <td>{{ $lowongan->quota }}</td>
                        <td>{{ substr($lowongan->deskripsi, 0, 50) }}...</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.lowongan.edit', $lowongan->id) }}" class="btn btn-warning">Edit</a>
                                <form method="POST" action="{{ route('admin.lowongan.destroy', $lowongan->id) }}" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
