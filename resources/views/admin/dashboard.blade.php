@extends('layouts.app')

@section('judul-halaman')
    <h1>Statistik Kehadiran Pemilih</h1>
    <p style="color:#64748b; margin-top:5px;">Pantau tingkat partisipasi suara secara realtime</p>
@endsection

@section('isi')

<!-- KOTAK ANGKA -->
<div style="display: flex; gap: 20px; margin-bottom: 30px;">
    <div style="background:white; padding:25px; border-radius:12px; flex:1; text-align:center;">
        <div style="color:#64748b; font-size:14px;">Total Siswa</div>
        <div style="font-size:30px; font-weight:bold; margin-top:8px;">{{ $totalStudents }}</div>
    </div>
    <div style="background:white; padding:25px; border-radius:12px; flex:1; text-align:center;">
        <div style="color:#64748b; font-size:14px;">Sudah Memilih</div>
        <div style="font-size:30px; font-weight:bold; color:#10b981; margin-top:8px;">{{ $votedStudents }}</div>
    </div>
    <div style="background:white; padding:25px; border-radius:12px; flex:1; text-align:center;">
        <div style="color:#64748b; font-size:14px;">Belum Memilih</div>
        <div style="font-size:30px; font-weight:bold; color:#f59e0b; margin-top:8px;">{{ $notVoted }}</div>
    </div>
</div>

<!-- TABEL/ISI LAINNYA TARUH DI BAWAH INI -->
<div style="background:white; padding:25px; border-radius:12px;">
    <h3 style="margin-bottom:15px;">Log Partisipasi Siswa</h3>
    <p style="color:#64748b; font-size:14px;">Daftar kehadiran siswa di bilik suara digital</p>
    
    <!-- Tabel kamu taruh di sini -->
</div>

@endsection