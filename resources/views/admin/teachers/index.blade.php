@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pemilih (Guru) — E-Voting</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f3f4f6; min-height: 100vh; display: flex; }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #4f46e5, #4338ca);
            color: white;
            padding: 1.5rem 1rem;
            position: fixed;
            height: 100vh;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2rem;
        }
        .sidebar-brand .icon {
            width: 40px; height: 40px; background: white; border-radius: 0.75rem;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; color: #4f46e5;
        }
        .sidebar-brand h2 { font-size: 1rem; line-height: 1.4; }
        .sidebar-menu { display: flex; flex-direction: column; gap: 0.25rem; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.85rem 1rem; border-radius: 0.75rem;
            color: #e0e7ff; text-decoration: none; margin-bottom: 0.25rem;
        }
        .sidebar-menu a.active, .sidebar-menu a:hover {
            background: rgba(255,255,255,0.15); color: white;
        }
        .sidebar-footer { margin-top: 2rem; }
        .admin-info {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 1rem; background: rgba(255,255,255,0.1); border-radius: 0.75rem; margin-bottom: 1rem;
        }
        .admin-avatar {
            width: 36px; height: 36px; background: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #4f46e5; font-weight: bold;
        }
        .reset-btn {
            width: 100%; padding: 0.75rem; margin-bottom: 0.5rem;
            border: none; border-radius: 0.5rem; cursor: pointer; font-weight: 600; text-align: left;
        }
        .reset-warning { background: #fef3c7; color: #d97706; }
        .reset-danger { background: #fee2e2; color: #dc2626; }
        .logout-btn {
            width: 100%; padding: 0.75rem; background: transparent;
            color: #e0e7ff; border: 1px solid rgba(255,255,255,0.2);
            border-radius: 0.5rem; cursor: pointer; font-weight: 600; margin-top: 0.5rem;
        }

        .main-content { flex: 1; margin-left: 260px; padding: 2rem; }
        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;
        }
        .page-title h1 { font-size: 1.4rem; color: #1f2937; }
        .page-title p { font-size: 0.9rem; color: #6b7280; margin-top: 0.25rem; }
        .header-actions { display: flex; gap: 0.75rem; }
        .btn {
            padding: 0.7rem 1.1rem; border-radius: 0.6rem; border: none;
            cursor: pointer; font-weight: 600; font-size: 0.85rem;
        }
        .btn-primary { background: linear-gradient(135deg, #4f46e5, #4338ca); color: white; }
        .btn-secondary { background: white; color: #4b5563; border: 1px solid #e5e7eb; }

        .table-container {
            background: white; border-radius: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #f3f4f6; }
        th { background: #f9fafb; font-weight: 600; font-size: 0.8rem; color: #6b7280; }
        .token-box {
            background: #f3f4f6; padding: 0.4rem 0.75rem; border-radius: 0.4rem;
            font-family: monospace; font-size: 0.8rem; color: #4b5563;
        }
        .delete-btn {
            background: #fee2e2; color: #dc2626; border: none; padding: 0.5rem; border-radius: 0.4rem; cursor: pointer;
        }
        .pagination {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1rem; font-size: 0.85rem; color: #6b7280;
        }
        .page-link {
            padding: 0.5rem 1rem; border: 1px solid #e5e7eb; background: white;
            border-radius: 0.5rem; text-decoration: none; color: #374151; margin-left: 0.5rem;
        }
        .page-link.disabled { opacity: 0.5; pointer-events: none; }

        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.5);
            display: none; align-items: center; justify-content: center; z-index: 999;
        }
        .modal-overlay.show { display: flex; }
        .modal {
            background: white; padding: 2rem; border-radius: 1rem; width: 90%; max-width: 500px;
        }
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block; font-size: 0.85rem; color: #4b5563; margin-bottom: 0.5rem; font-weight: 600;
        }
        .form-group input {
            width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.5rem;
        }
        .form-actions { display: flex; gap: 0.75rem; margin-top: 1.5rem; }
        .cancel { flex: 1; padding: 0.75rem; background: #f3f4f6; border: none; border-radius: 0.5rem; cursor: pointer; font-weight: 600; }
        .save { flex: 1; padding: 0.75rem; background: linear-gradient(135deg, #4f46e5, #4338ca); color: white; border: none; border-radius: 0.5rem; cursor: pointer; font-weight: 600; }
        .alert-success {
            background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="icon">E</div>
        <h2>E-Voting<br>SMA Negeri 3 Balikpapan</h2>
    </div>

    <nav class="sidebar-menu">
        <a href="{{ route('admin.students.index') }}">👥 Daftar Siswa</a>
        <a href="{{ route('admin.teachers.index') }}" class="active">👤 Daftar Guru</a>
        <a href="#">📋 Daftar Kandidat</a>
        <a href="#">📊 Statistik</a>
        <a href="#">⏱️ Polling Sementara</a>
        <a href="#">⚙️ Pengaturan</a>
    </nav>

    <div class="sidebar-footer">
        <div class="admin-info">
            <div class="admin-avatar">A</div>
            <div>
                <strong>Administrator</strong>
                <p style="font-size:0.8rem; opacity:0.8;">admin@electos.my.id</p>
            </div>
        </div>
        <button class="reset-btn reset-warning">⏱️ Reset Suara Masuk Saja</button>
        <button class="reset-btn reset-danger">🗑️ Reset Data Pemilihan</button>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">🚪 Keluar Panel</button>
        </form>
    </div>
</aside>

<main class="main-content">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="page-header">
        <div class="page-title">
            <h1>Daftar Pemilih (Guru)</h1>
            <p>Import data pemilih dan kelola akun login guru</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-secondary" onclick="openModal('importModal')">📂 Import Excel</button>
            <button class="btn btn-primary" onclick="openModal('addModal')">+ Tambah Guru</button>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>NAMA LENGKAP</th>
                    <th>NIP (USERNAME)</th>
                    <th>TOKEN (PASSWORD)</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $t)
                <tr>
                    <td>{{ $t->name }}</td>
                    <td>{{ $t->nip }}</td>
                    <td><div class="token-box">{{ $t->token }}</div></td>
                    <td>
                        <form action="{{ route('admin.teachers.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:#9ca3af; padding:2rem;">
                        Belum ada data guru. Klik "Tambah Guru" atau "Import Excel" untuk memulai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            <div>Menampilkan {{ $teachers->firstItem() ?: 0 }}–{{ $teachers->lastItem() ?: 0 }} dari {{ $teachers->total() }}</div>
            <div>
                @if($teachers->onFirstPage())
                    <span class="page-link disabled">Sebelumnya</span>
                @else
                    <a href="{{ $teachers->previousPageUrl() }}" class="page-link">Sebelumnya</a>
                @endif
                @if($teachers->hasMorePages())
                    <a href="{{ $teachers->nextPageUrl() }}" class="page-link">Selanjutnya</a>
                @else
                    <span class="page-link disabled">Selanjutnya</span>
                @endif
            </div>
        </div>
    </div>
</main>

<div class="modal-overlay" id="addModal">
    <div class="modal">
        <h3 style="margin-bottom:1.25rem;">Tambah Guru Baru</h3>
        <form action="{{ route('admin.teachers.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Contoh: Dra. Siti Aminah">
            </div>
            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" required placeholder="Contoh: 198001012000011001">
            </div>
            <div class="form-actions">
                <button type="button" class="cancel" onclick="closeModal('addModal')">Batal</button>
                <button type="submit" class="save">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="importModal">
    <div class="modal">
        <h3 style="margin-bottom:0.75rem;">Import Data Guru</h3>
        <p style="font-size:0.85rem; color:#6b7280; margin-bottom:1.25rem;">
            Format kolom file: <strong>nama_lengkap | nip</strong>
        </p>
        <form action="{{ route('admin.teachers.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Pilih File Excel (.xlsx, .xls, .csv)</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required>
            </div>
            <div class="form-actions">
                <button type="button" class="cancel" onclick="closeModal('importModal')">Batal</button>
                <button type="submit" class="save">Import</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).classList.add('show');
}
function closeModal(id) {
    document.getElementById(id).classList.remove('show');
}
</script>

</body>
</html>
@endsection