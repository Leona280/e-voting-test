@extends('layouts.app')

@section('content')
<div class="wadah">
    <h1>Kelola Kandidat Ketua OSIS & MPK</h1>
    <p class="sub">Tambah, perbarui, dan daftar pasangan calon</p>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div style="display:flex; gap:10px;">
            <button style="padding:8px 15px; background:#4f46e5; color:white; border:none; border-radius:6px;">🗂️ Kartu</button>
            <button style="padding:8px 15px; background:white; border:1px solid #e2e8f0; border-radius:6px;">📋 Tabel</button>
        </div>
        <a href="{{ route('candidates.create') }}">+ Tambah Kandidat</a>
    </div>

    <!-- ================================== -->
    <!-- BAGIAN MPK — DITAMPILKAN DULUAN ✅ -->
    <!-- ================================== -->
    <h2 style="font-size:18px; margin:30px 0 15px; color:#1e293b; border-bottom:2px solid #e2e8f0; padding-bottom:8px;">Pemilihan Ketua MPK</h2>
    
    @if($mpkCandidates->isNotEmpty())
    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:20px;">
        @foreach($mpkCandidates as $c)
        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
            <div style="background:linear-gradient(135deg, #1e1b4b, #312e81); color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;">
                <span style="background:rgba(255,255,255,0.2); padding:5px 12px; border-radius:20px; font-weight:bold;">PASLON #{{ $c->number }}</span>
                <div style="display:flex; gap:8px;">
                    <a href="{{ route('candidates.edit', $c->id) }}" style="width:32px; height:32px; background:white; border-radius:50%; display:flex; align-items:center; justify-content:center; text-decoration:none;">✏️</a>
                    <form action="{{ route('candidates.destroy', $c->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="width:32px; height:32px; background:white; border-radius:50%; border:none; cursor:pointer;">🗑️</button>
                    </form>
                </div>
            </div>
            <div style="padding:20px;">
                <h3 style="font-size:18px; margin-bottom:5px;">Kandidat {{ $c->number }} ({{ $c->chairman_name }} & {{ $c->vice_name }})</h3>
                <p style="color:#4f46e5; font-size:14px; margin-bottom:15px;">Kandidat Ketua MPK</p>

                <div style="margin-bottom:12px;">
                    <strong style="font-size:13px; color:#374151;">💡 VISI</strong>
                    <p style="color:#4b5563; font-size:14px; margin-top:4px;">{{ $c->vision }}</p>
                </div>

                <div>
                    <strong style="font-size:13px; color:#10b981;">✅ PROGRAM KERJA</strong>
                    @if(!empty($c->programs))
                    <ul style="padding-left:18px; margin-top:4px;">
                        @foreach($c->programs as $prog)
                        <li style="font-size:13px; color:#4b5563; margin-bottom:2px;">{{ $prog }}</li>
                        @endforeach
                    </ul>
                    @else
                    <p style="color:#94a3b8; font-size:13px; margin-top:4px;">Belum ada program</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p style="color:#94a3b8; padding:15px; text-align:center;">Belum ada kandidat MPK. Klik "Tambah Kandidat" untuk menambahkan.</p>
    @endif

    <!-- ================================== -->
    <!-- BAGIAN OSIS — SETELAH MPK ✅       -->
    <!-- ================================== -->
    <h2 style="font-size:18px; margin:40px 0 15px; color:#1e293b; border-bottom:2px solid #e2e8f0; padding-bottom:8px;">Pemilihan Ketua OSIS</h2>
    
    @if($osisCandidates->isNotEmpty())
    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:20px;">
        @foreach($osisCandidates as $c)
        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
            <div style="background:linear-gradient(135deg, #1e1b4b, #312e81); color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;">
                <span style="background:rgba(255,255,255,0.2); padding:5px 12px; border-radius:20px; font-weight:bold;">PASLON #{{ $c->number }}</span>
                <div style="display:flex; gap:8px;">
                    <a href="{{ route('candidates.edit', $c->id) }}" style="width:32px; height:32px; background:white; border-radius:50%; display:flex; align-items:center; justify-content:center; text-decoration:none;">✏️</a>
                    <form action="{{ route('candidates.destroy', $c->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="width:32px; height:32px; background:white; border-radius:50%; border:none; cursor:pointer;">🗑️</button>
                    </form>
                </div>
            </div>
            <div style="padding:20px;">
                <h3 style="font-size:18px; margin-bottom:5px;">Kandidat {{ $c->number }} ({{ $c->chairman_name }} & {{ $c->vice_name }})</h3>
                <p style="color:#4f46e5; font-size:14px; margin-bottom:15px;">Kandidat Ketua OSIS</p>

                <div style="margin-bottom:12px;">
                    <strong style="font-size:13px; color:#374151;">💡 VISI</strong>
                    <p style="color:#4b5563; font-size:14px; margin-top:4px;">{{ $c->vision }}</p>
                </div>

                <div>
                    <strong style="font-size:13px; color:#10b981;">✅ PROGRAM KERJA</strong>
                    @if(!empty($c->programs))
                    <ul style="padding-left:18px; margin-top:4px;">
                        @foreach($c->programs as $prog)
                        <li style="font-size:13px; color:#4b5563; margin-bottom:2px;">{{ $prog }}</li>
                        @endforeach
                    </ul>
                    @else
                    <p style="color:#94a3b8; font-size:13px; margin-top:4px;">Belum ada program</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p style="color:#94a3b8; padding:15px; text-align:center;">Belum ada kandidat OSIS. Klik "Tambah Kandidat" untuk menambahkan.</p>
    @endif
</div>
@endsection