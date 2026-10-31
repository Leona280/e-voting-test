@extends('layouts.app')

@section('judul-halaman')
    <h1>Daftar Pemilih (Siswa)</h1>
    <p style="color:#64748b; margin-top:5px;">Import data pemilih dan kelola akun login siswa</p>
@endsection

@section('isi')

<!-- Bagian Import -->
<div style="background:white; padding:25px; border-radius:12px; margin-bottom:20px;">
    <h3 style="margin-bottom:10px;">Import Data Siswa</h3>
    <p style="color:#64748b; font-size:14px; margin-bottom:15px;">Format kolom: nama, nis, kelas, password (Excel/CSV)</p>
    
    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <button style="padding:10px 15px; border:1px solid #e2e8f0; background:white; border-radius:6px; cursor:pointer;">⬇️ Download Template</button>
        <button style="padding:10px 15px; border:1px solid #e2e8f0; background:white; border-radius:6px; cursor:pointer;">📁 Pilih File Excel / CSV</button>
        <button style="padding:10px 20px; background:#4f46e5; color:white; border:none; border-radius:6px; cursor:pointer;">Import Data</button>
    </div>
</div>

<!-- Tabel Daftar Siswa -->
<div style="background:white; padding:25px; border-radius:12px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <h3>Daftar Pemilih Terdaftar</h3>
            <p style="color:#64748b; font-size:14px;">Cari dan kelola data akun siswa</p>
        </div>
        <div>
            <input type="text" placeholder="Cari nama, kelas, NIS..." style="padding:10px 15px; border:1px solid #e2e8f0; border-radius:6px; width:250px;">
        </div>
    </div>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="text-align:left; color:#64748b; font-size:13px;">
                <th style="padding:10px;">NAMA LENGKAP</th>
                <th style="padding:10px;">KELAS</th>
                <th style="padding:10px;">NIS</th>
                <th style="padding:10px;">TOKEN / PASSWORD</th>
                <th style="padding:10px;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-top:1px solid #f1f5f9;">
                <td style="padding:15px;">Siswa Dummy 1</td>
                <td style="padding:15px;"><span style="background:#eef2ff; color:#4f46e5; padding:4px 10px; border-radius:20px; font-size:13px;">X-A</span></td>
                <td style="padding:15px;">1001</td>
                <td style="padding:15px; font-family:monospace; background:#fef3c7; padding:4px 8px; border-radius:4px; font-size:12px;">token1001</td>
                <td style="padding:15px;"><button style="color:red; border:none; background:none; cursor:pointer;">🗑️</button></td>
            </tr>
            <tr style="border-top:1px solid #f1f5f9;">
                <td style="padding:15px;">Siswa Dummy 2</td>
                <td style="padding:15px;"><span style="background:#eef2ff; color:#4f46e5; padding:4px 10px; border-radius:20px; font-size:13px;">X-B</span></td>
                <td style="padding:15px;">1002</td>
                <td style="padding:15px; font-family:monospace; background:#fef3c7; padding:4px 8px; border-radius:4px; font-size:12px;">token1002</td>
                <td style="padding:15px;"><button style="color:red; border:none; background:none; cursor:pointer;">🗑️</button></td>
            </tr>
        </tbody>
    </table>
</div>

@endsection