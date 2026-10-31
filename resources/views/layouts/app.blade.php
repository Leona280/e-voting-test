<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: sans-serif; }
        body { background: #f8fafc; }
        
        .wadah { display: flex; min-height: 100vh; }
        
        /* SIDEBAR KIRI */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2b2486, #3b34b8);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
        }
        
        .sidebar .judul {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 30px;
        }
        .sidebar .judul span {
            width: 40px; height: 40px; background: white; color: #3b34b8;
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 18px;
        }
        .sidebar .judul h2 { font-size: 16px; }
        .sidebar .judul p { font-size: 11px; opacity: 0.7; }
        
        .menu { display: flex; flex-direction: column; gap: 5px; }
        .menu a {
            color: rgba(255,255,255,0.7); text-decoration: none;
            padding: 12px 15px; border-radius: 8px;
            margin-bottom: 4px;
        }
        .menu a.aktif, .menu a:hover {
            background: rgba(255,255,255,0.15);
            color: white; border-left: 3px solid #a5b4fc;
        }
        
        .bawah { margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .admin { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; }
        .admin .foto {
            width: 36px; height: 36px; border-radius: 50%;
            background: #6366f1; display: flex; align-items: center; justify-content: center;
            font-weight: bold;
        }
        .tombol-bawah {
            width: 100%; padding: 10px 15px; margin-bottom: 8px;
            border: none; border-radius: 6px; cursor: pointer; text-align: left;
        }
        .merah { background: rgba(220,38,38,0.2); color: #fca5a5; }
        .kuning { background: rgba(234,179,8,0.2); color: #fde047; }
        .abu { background: rgba(107,114,128,0.2); color: #d1d5db; }
        
        /* KANAN */
        .konten { flex: 1; margin-left: 260px; padding: 30px; }
        .atas { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .atas .foto-kecil {
            width: 40px; height: 40px; border-radius: 50%;
            background: #6366f1; color: white; display: flex; align-items: center; justify-content: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="wadah">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="judul">
                <span>E</span>
                <div>
                    <h2>E-Voting</h2>
                    <p>SMA Negeri 3 Balikpapan</p>
                </div>
            </div>
            
            <div class="menu">
                <a href="{{ url('/admin/students') }}" class="{{ request()->is('admin/students*') ? 'aktif' : '' }}">👥 Daftar Siswa</a>
                <a href="{{ url('/admin/candidates') }}" class="{{ request()->is('admin/candidates*') ? 'aktif' : '' }}">🗳️ Daftar Kandidat</a>
                <a href="{{ url('/admin/dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'aktif' : '' }}">📊 Statistik</a>
                <a href="{{ url('/admin/polling') }}" class="{{ request()->is('admin/polling') ? 'aktif' : '' }}">📈 Polling Sementara</a>
                <a href="{{ url('/admin/settings') }}" class="{{ request()->is('admin/settings') ? 'aktif' : '' }}">⚙️ Pengaturan</a>
            </div>
            
            <div class="bawah">
                <div class="admin">
                    <div class="foto">A</div>
                    <div>
                        <div style="font-size:14px; font-weight:bold;">Administrator</div>
                        <div style="font-size:12px; opacity:0.6;">admin@e-voting.test</div>
                    </div>
                </div>
                <button class="tombol-bawah merah">🗑️ Reset Data Pemilihan</button>
                <button class="tombol-bawah kuning">🔄 Reset Suara Masuk Saja</button>
                <form action="{{ url('/logout') }}" method="POST">
                    <button type="submit" class="tombol-bawah abu" style="width:100%;">🚪 Keluar Panel</button>
                </form>
            </div>
        </div>
        
        <!-- KANAN: ISI HALAMAN -->
        <div class="konten">
            <div class="atas">
                <div>
                    @yield('judul-halaman')
                </div>
                <div class="foto-kecil">A</div>
            </div>
            
            @yield('isi')
        </div>
    </div>
</body>
</html>