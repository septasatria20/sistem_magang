<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Magang - Sistem Magang</title>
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
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        textarea { min-height: 80px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn { padding: 12px 30px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background-color: #45a049; }
        .error { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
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
            <h1>Form Pendaftaran Magang</h1>
            <a href="{{ route('login.show') }}" class="back-btn">Kembali ke Login</a>
        </div>
        
        <div class="content">
            @if($errors->any())
                <div class="error">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('guest.daftar.store') }}">
                @csrf
                
                <div class="form-group">
                    <label for="id_lowongan">Pilih Lowongan *</label>
                    <select name="id_lowongan" id="id_lowongan" required>
                        <option value="">-- Pilih Lowongan --</option>
                        @foreach($lowongans as $lowongan)
                            <option value="{{ $lowongan->id }}">{{ $lowongan->posisi }} - {{ $lowongan->department->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input type="text" name="name" id="name" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select name="gender" id="gender" required>
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" name="dob" id="dob" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="address">Address *</label>
                    <textarea name="address" id="address" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="no_telp">No. Telepon *</label>
                    <input type="text" name="no_telp" id="no_telp" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="university">Universitas *</label>
                        <input type="text" name="university" id="university" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="major">Major *</label>
                        <input type="text" name="major" id="major" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="ipk">IPK *</label>
                    <input type="number" name="ipk" id="ipk" step="0.01" min="0" max="4" required>
                </div>
                
                <div class="form-group">
                    <label for="path_cv">Path CV</label>
                    <input type="text" name="path_cv" id="path_cv" placeholder="https://">
                </div>
                
                <button type="submit" class="btn">Kirim Pendaftaran
                </button>
            </form>
        </div>
    </div>
</body>
</html>
