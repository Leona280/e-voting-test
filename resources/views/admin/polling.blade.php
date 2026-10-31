@extends('layouts.app')

@section('judul-halaman')
    <h1>Polling Sementara</h1>
    <p style="color:#64748b; margin-top:5px;">Hasil perolehan suara sementara secara realtime dan transparan</p>
@endsection

@section('isi')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
    <div></div>
    <div style="display:flex; gap:10px;">
        <button style="padding:10px 20px; background:#10b981; color:white; border:none; border-radius:6px; cursor:pointer;">📊 Export Excel</button>
        <button style="padding:10px 20px; background:#4f46e5; color:white; border:none; border-radius:6px; cursor:pointer;">📄 Cetak Berita Acara (PDF)</button>
    </div>
</div>

<!-- Kotak Ringkasan -->
<div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; margin-bottom:30px;">
    <div style="background:white; padding:25px; border-radius:12px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
            <span style="color:#64748b; font-size:14px;">Total Suara Masuk</span>
            <span style="background:#eef2ff; color:#4f46e5; padding:3px 8px; border-radius:10px; font-size:12px;">Realtime</span>
        </div>
        <div style="font-size:32px; font-weight:bold;">1 Suara</div>
        <div style="color:#94a3b8; font-size:13px; margin-top:5px;">Dari 5 siswa terdaftar</div>
    </div>
    
    <div style="background:white; padding:25px; border-radius:12px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
            <span style="color:#64748b; font-size:14px;">Jumlah Kandidat</span>
            <span style="background:#dcfce7; color:#166534; padding:3px 8px; border-radius:10px; font-size:12px;">Terdaftar</span>
        </div>
        <div style="font-size:32px; font-weight:bold;">3 Pasangan</div>
        <div style="color:#94a3b8; font-size:13px; margin-top:5px;">Aktif di kertas suara</div>
    </div>
    
    <div style="background:white; padding:25px; border-radius:12px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
            <span style="color:#64748b; font-size:14px;">Belum Memilih</span>
            <span style="background:#fee2e2; color:#dc2626; padding:3px 8px; border-radius:10px; font-size:12px;">Sisa Suara</span>
        </div>
        <div style="font-size:32px; font-weight:bold; color:#f59e0b;">4 Siswa</div>
        <div style="color:#94a3b8; font-size:13px; margin-top:5px;">Belum menggunakan hak suara</div>
    </div>
</div>

<!-- Detail Suara -->
<div style="background:white; padding:25px; border-radius:12px;">
    <h3 style="margin-bottom:20px;">Detail Perolehan Suara Pasangan Calon</h3>
    <p style="color:#64748b; font-size:14px; margin-bottom:25px;">Rasio perolehan masing-masing pasangan calon ketua OSIS</p>
    
    <div style="display:flex; align-items:center; gap:20px; padding:15px; border:1px solid #f1f5f9; border-radius:8px; margin-bottom:15px;">
        <div style="width:40px; height:40px; background:#eef2ff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold; color:#4f46e5;">01</div>
        <div style="flex:1;">
            <div style="font-weight:bold;">Kandidat 01 (Calon A & Calon B)</div>
            <div style="color:#64748b; font-size:13px;">Calon Ketua & Wakil Ketua OSIS</div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:20px; font-weight:bold;">1 Suara</div>
            <div style="color:#4f46e5; font-size:13px;">100% Dari Total Suara</div>
        </div>
    </div>
    
    <div style="display:flex; align-items:center; gap:20px; padding:15px; border:1px solid #f1f5f9; border-radius:8px; margin-bottom:15px;">
        <div style="width:40px; height:40px; background:#f3f4f6; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold; color:#6b7280;">02</div>
        <div style="display:flex; align-items:center; gap:20px; padding:15px; border:1px solid #f1f5f9; border-radius:8px; margin-bottom:15px;">
        <div style="width:40px; height:40px; background:#f3f4f6; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold; color:#6b7280;">02</div>
        <div style="flex:1;">
            <div style="font-weight:bold;">Kandidat 02 (Calon C & Calon D)</div>
            <div style="color:#64748b; font-size:13px;">Calon Ketua & Wakil Ketua OSIS</div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:20px; font-weight:bold;">0 Suara</div>
            <div style="color:#94a3b8; font-size:13px;">0% Dari Total Suara</div>
        </div>
    </div>
    
    <div style="display:flex; align-items:center; gap:20px; padding:15px; border:1px solid #f1f5f9; border-radius:8px;">
        <div style="width:40px; height:40px; background:#f3f4f6; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold; color:#6b7280;">03</div>
        <div style="flex:1;">
            <div style="font-weight:bold;">Kandidat 03 (Calon E & Calon F)</div>
            <div style="color:#64748b; font-size:13px;">Calon Ketua & Wakil Ketua OSIS</div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:20px; font-weight:bold;">0 Suara</div>
            <div style="color:#94a3b8; font-size:13px;">0% Dari Total Suara</div>
        </div>
    </div>
</div>

@endsection