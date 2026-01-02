<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleksi Pendaftar - Sistem Magang</title>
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
        .logout-btn { padding: 10px 20px; background-color: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .content { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; font-size: 13px; }
        table th { background-color: #f8f9fa; font-weight: bold; }
        .btn { padding: 8px 15px; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .btn-success { background-color: #4CAF50; }
        .btn-danger { background-color: #e74c3c; }
        .badge { padding: 5px 10px; border-radius: 3px; font-size: 11px; font-weight: bold; }
        .badge-pending { background-color: #f39c12; color: white; }
        .badge-approved { background-color: #4CAF50; color: white; }
        .badge-rejected { background-color: #e74c3c; color: white; }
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
            <h1>Seleksi Pendaftar</h1>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        
        <div class="content">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Posisi</th>
                        <th>Departemen</th>
                        <th>Universitas</th>
                        <th>Jurusan</th>
                        <th>IPK</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendaftars as $pendaftar)
                    <tr>
                        <td>{{ $pendaftar->id }}</td>
                        <td>{{ $pendaftar->name }}</td>
                        <td>{{ $pendaftar->lowongan->posisi }}</td>
                        <td>{{ $pendaftar->lowongan->department->name }}</td>
                        <td>{{ $pendaftar->university }}</td>
                        <td>{{ $pendaftar->major }}</td>
                        <td>{{ $pendaftar->ipk }}</td>
                        <td>
                            @if($pendaftar->status == 'P')
                                <span class="badge badge-pending">Pending</span>
                            @elseif($pendaftar->status == 'A')
                                <span class="badge badge-approved">Approved</span>
                            @else
                                <span class="badge badge-rejected">Rejected</span>
                            @endif
                        </td>
                        <td>
                            @if($pendaftar->status == 'P')
                                <form method="POST" action="{{ route('admin.pendaftar.approve', $pendaftar->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.pendaftar.reject', $pendaftar->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Reject</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
