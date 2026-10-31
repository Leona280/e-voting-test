@extends('layouts.app')

@section('judul-halaman')
    <h1>Pengaturan Sistem</h1>
    <p style="color:#64748b; margin-top:5px;">Konfigurasi pemilih, keamanan, dan akun administrator</p>
@endsection

@section('isi')

<!-- Bagian Password Default -->
<div style="background:white; padding:25px; border-radius:12px; margin-bottom:20px;">
    <h3 style="margin-bottom:5px;">Pengaturan Pemilih (Siswa)</h3>
    <p style="color:#64748b; font-size:14px; margin-bottom:20px;">Kata sandi/token standar untuk akun siswa baru</p>
    
    <div style="margin-bottom:10px;">
        <label style="display:block; color:#374151; font-size:14px; margin-bottom:8px;">PASSWORD / TOKEN DEFAULT PEMILIH</label>
        <input type="text" value="Siswa123" style="width:100%; max-width:350px; padding:12px 15px; border:1px solid #e2e8f0; border-radius:8px; font-size:14px;">
        <p style="color:#64748b; font-size:13px; margin-top:8px;">Digunakan untuk akun siswa yang tidak diisi kata sandinya saat import data</p>
    </div>
</div>

<!-- Bagian Jadwal Voting -->
<div style="background:white; padding:25px; border-radius:12px; margin-bottom:20px;">
    <h3 style="margin-bottom:5px;">Jadwal Pelaksanaan Voting</h3>
    <p style="color:#64748b; font-size:14px; margin-bottom:20px;">Atur waktu mulai dan selesai pemungutan suara</p>
    
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div>
            <label style="display:block; color:#374151; font-size:14px; margin-bottom:8px;">WAKTU MULAI VOTING</label>
            <input type="datetime-local" value="2026-09-30T09:03" style="width:100%; padding:12px 15px; border:1px solid #e2e8f0; border-radius:8px;">
        </div>
        <div>
            <label style="display:block; color:#374151; font-size:14px; margin-bottom:8px;">WAKTU SELESAI VOTING</label>
            <input type="datetime-local" value="2026-10-31T11:03" style="width:100%; padding:12px 15px; border:1px solid #e2e8f0; border-radius:8px;">
        </div>
    </div>
    
    <p style="color:#64748b; font-size:13px; margin-top:15px;">Sebelum waktu mulai: halaman voting tidak bisa diakses. Setelah waktu selesai: sistem otomatis tutup.</p>
    
    <div style="background:#dcfce7; color:#166534; padding:12px 15px; border-radius:8px; margin-top:20px; display:flex; align-items:center; gap:8px;">
        ✅ Status saat ini: <strong>Voting sedang berlangsung</strong>
    </div>
</div>

<!-- Bagian Zona Waktu -->
<div style="background:white; padding:25px; border-radius:12px; margin-bottom:20px;">
    <h3 style="margin-bottom:5px;">Zona Waktu Indonesia</h3>
    <p style="color:#64748b; font-size:14px; margin-bottom:20px;">Sesuaikan jam server dengan lokasi sekolah</p>
    
    <label style="display:block; color:#374151; font-size:14px; margin-bottom:8px;">PILIH ZONA WAKTU</label>
    <select style="width:100%; max-width:350px; padding:12px 15px; border:1px solid #e2e8f0; border-radius:8px; font-size:14px; margin-bottom:15px;">
        <option>WIB — Waktu Indonesia Barat (UTC+7)</option>
        <option selected>WITA — Waktu Indonesia Tengah (UTC+8)</option>
        <option>WIT — Waktu Indonesia Timur (UTC+9)</option>
    </select>
    
    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:10px; max-width:500px;">
        <div style="padding:12px; border:2px solid #e2e8f0; border-radius:8px; text-align:center;">
            <div style="display:flex; align-items:center; justify-content:center; gap:5px; font-weight:bold; margin-bottom:5px;">🟦 WIB</div>
            <div style="font-size:14px; color:#64748b;">08:47:40</div>
        </div>
        <div style="padding:12px; border:2px solid #10b981; border-radius:8px; text-align:center; background:#f0fdf4;">
            <div style="display:flex; align-items:center; justify-content:center; gap:5px; font-weight:bold; color:#166534; margin-bottom:5px;">🟩 WITA</div>
            <div style="font-size:14px; color:#166534; font-weight:bold;">09:47:40</div>
        </div>
        <div style="padding:12px; border:2px solid #e2e8f0; border-radius:8px; text-align:center;">
            <div style="display:flex; align-items:center; justify-content:center; gap:5px; font-weight:bold; margin-bottom:5px;">🟧 WIT</div>
            <div style="font-size:14px; color:#64748b;">10:47:40</div>
        </div>
    </div>
</div>

<!-- Bagian Password Reset Suara -->
<div style="background:white; padding:25px; border-radius:12px; margin-bottom:20px;">
    <h3 style="margin-bottom:5px;">⚠️ Kata Sandi Khusus Reset Suara Masuk</h3>
    <p style="color:#64748b; font-size:14px; margin-bottom:20px;">Dibutuhkan saat menekan tombol "Reset Suara Masuk" di sidebar</p>
    
    <label style="display:block; color:#374151; font-size:14px; margin-bottom:8px;">PASSWORD RESET SUARA</label>
    <input type="password" value="admin123" style="width:100%; max-width:350px; padding:12px 15px; border:1px solid #fbbf24; border-radius:8px; font-size:14px; background:#fffbeb;">
    <p style="color:#d97706; font-size:13px; margin-top:8px;">Kata sandi ini diminta saat menekan tombol Reset Suara Masuk di sidebar.</p>
</div>

<!-- Bagian Ubah Password Admin -->
<div style="background:white; padding:25px; border-radius:12px;">
    <h3 style="margin-bottom:5px;">🔐 Ubah Kata Sandi Akun Administrator</h3>
    <p style="color:#64748b; font-size:14px; margin-bottom:20px;">Kosongkan jika tidak ingin mengubah kata sandi login admin</p>
    
    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:20px;">
        <div>
            <label style="display:block; color:#374151; font-size:14px; margin-bottom:8px;">PASSWORD SAAT INI</label>
            <input type="password" placeholder="Masukkan kata sandi lama" style="width:100%; padding:12px 15px; border:1px solid #e2e8f0; border-radius:8px;">
        </div>
        <div>
            <label style="display:block; color:#374151; font-size:14px; margin-bottom:8px;">PASSWORD BARU</label>
            <input type="password" placeholder="Minimal 6 karakter" style="width:100%; padding:12px 15px; border:1px solid #e2e8f0; border-radius:8px;">
        </div>
        <div>
            <label style="display:block; color:#374151; font-size:14px; margin-bottom:8px;">KONFIRMASI PASSWORD BARU</label>
            <input type="password" placeholder="Ulangi kata sandi baru" style="width:100%; padding:12px 15px; border:1px solid #e2e8f0; border-radius:8px;">
        </div>
    </div>
    
    <div style="display:flex; gap:15px; justify-content:flex-end; margin-top:25px;">
        <button style="padding:12px 25px; border:1px solid #e2e8f0; background:white; border-radius:8px; cursor:pointer;">Kembali ke Dashboard</button>
        <button style="padding:12px 25px; background:#4f46e5; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:bold;">✓ Simpan Semua Perubahan</button>
    </div>
</div>

@endsection