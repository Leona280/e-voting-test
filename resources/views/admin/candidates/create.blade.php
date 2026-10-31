@extends('layouts.app')

@section('content')
<div style="max-width:700px; margin:30px auto; padding:25px; background:white; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.08);">
    <h2 style="margin-bottom:25px;">Tambah Kandidat Baru</h2>

    <form action="{{ route('candidates.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Jenis Pemilihan</label>
            <select name="type" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                <option value="mpk">MPK</option>
                <option value="osis">OSIS</option>
            </select>
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Nomor Urut Paslon</label>
            <input type="number" name="number" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Nama Ketua</label>
            <input type="text" name="chairman_name" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Nama Wakil Ketua</label>
            <input type="text" name="vice_name" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Slogan</label>
            <input type="text" name="slogan" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Visi</label>
            <textarea name="vision" rows="3" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;"></textarea>
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Misi</label>
            <textarea name="mission" rows="3" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;"></textarea>
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Program Kerja (pisahkan dengan baris baru)</label>
            <textarea name="programs" rows="4" placeholder="Program 1&#10;Program 2&#10;Program 3" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;"></textarea>
        </div>

        <div style="display:flex; gap:10px;">
            <a href="{{ route('candidates.index') }}" style="padding:10px 20px; background:#eee; color:#333; border-radius:6px; text-decoration:none;">Kembali</a>
            <button type="submit" style="padding:10px 20px; background:#4f46e5; color:white; border:none; border-radius:6px; font-weight:bold;">Simpan Kandidat</button>
        </div>
    </form>
</div>
@endsection