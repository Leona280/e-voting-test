@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting — {{ $setting->school_name ?? 'Pemilihan Sekolah' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
        }
        .user-tag {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: white;
            padding: 0.5rem 1rem;
            border-radius: 999px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            font-size: 0.85rem;
            color: #475569;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .page-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .page-header h1 {
            font-size: 1.35rem;
            color: #1e293b;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        .page-header p {
            color: #64748b;
            font-size: 0.9rem;
        }
        .section-block {
            margin-bottom: 3rem;
        }
        .section-title {
            font-size: 1.15rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .cards-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 1.5rem;
        }
        .card {
            background: white;
            border-radius: 1rem;
            padding: 1.75rem;
            box-shadow: 0 4px 16px rgba(79, 70, 229, 0.06);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(79, 70, 229, 0.12);
        }
        .card.mpk-selected {
            border-color: #10b981;
            background: #f0fdf4;
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.15);
        }
        .card.osis-selected {
            border-color: #4f46e5;
            background: #eef2ff;
            box-shadow: 0 8px 24px rgba(79, 70, 229, 0.15);
        }
        .num-badge {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .candidate-img {
            width: 100%;
            height: 140px;
            background: #f1f5f9;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .candidate-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .candidate-img span {
            font-size: 2.5rem;
            color: #cbd5e1;
        }
        .card h3 {
            font-size: 1.05rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }
        .card .sub-title {
            font-size: 0.8rem;
            color: #6366f1;
            margin-bottom: 1rem;
        }
        .vision-preview {
            background: #f8fafc;
            border-radius: 0.5rem;
            padding: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.8rem;
            color: #475569;
            line-height: 1.5;
        }
        .btn-row {
            display: flex;
            gap: 0.75rem;
        }
        .btn-vm {
            flex: 1;
            padding: 0.65rem;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 0.5rem;
            color: #475569;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-vm:hover {
            border-color: #4f46e5;
            color: #4f46e5;
        }
        .btn-pick {
            flex: 1;
            padding: 0.65rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
        }
        .btn-pick.mpk-active {
            background: #10b981;
        }
        .hidden-radio {
            display: none;
        }
        .error-note {
            color: #ef4444;
            text-align: center;
            margin-top: 0.75rem;
            font-size: 0.85rem;
            display: none;
        }
        .confirm-bar {
            text-align: center;
            margin-top: 2rem;
        }
        .confirm-btn {
            padding: 0.85rem 2.5rem;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .confirm-btn:hover {
            transform: scale(1.05);
        }
        .footer {
            text-align: center;
            margin-top: 3rem;
            font-size: 0.8rem;
            color: #94a3b8;
        }
        .modal-wrap {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
            display: none;
        }
        .modal-wrap.show {
            display: flex;
        }
        .modal-box {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            max-width: 480px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
        }
        .modal-box h3 {
            margin-bottom: 1rem;
            color: #1e293b;
        }
        .modal-box p {
            margin-bottom: 0.75rem;
            color: #475569;
            line-height: 1.6;
            font-size: 0.9rem;
        }
        .modal-actions {
            margin-top: 1.5rem;
            display: flex;
            gap: 0.75rem;
        }
        .modal-actions button {
            flex: 1;
            padding: 0.7rem;
            border-radius: 0.5rem;
            border: none;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-close {
            background: #f1f5f9;
            color: #475569;
        }
        .btn-send {
            background: #4f46e5;
            color: white;
        }
        @media (max-width: 992px) {
            .cards-wrapper {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }
        }
        @media (max-width: 768px) {
            .user-tag {
                position: static;
                text-align: right;
                margin-bottom: 1rem;
            }
            .cards-wrapper {
                grid-template-columns: 1fr;
            }
        }

        .confirm-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
            filter: grayscale(30%);
        }
    </style>
</head>
<body>
    <div class="user-tag">{{ Auth::guard('student')->user()->name ?? 'Siswa' }}</div>

    <div class="container">
        <div class="page-header">
            <h1>E-VOTING {{ strtoupper($setting->school_name ?? 'SEKOLAH') }}</h1>
            <p>Periode {{ $setting->period ?? '2026/2027' }}</p>
        </div>

        <form action="{{ route('vote.store') }}" method="POST" id="voteForm">
            @csrf

            {{-- BAGIAN MPK --}}
            <div class="section-block">
                <h2 class="section-title">Pemilihan Pasangan Ketua & Wakil Ketua MPK</h2>
                <div class="cards-wrapper">
                    @foreach($mpkCandidates as $calon)
                    <div class="card" id="mpk-card-{{ $calon->id }}"
                         onclick="choose('mpk', {{ $calon->id }}, '{{ $calon->chairman_name }} & {{ $calon->vice_name }}')">
                        
                        <div class="num-badge">{{ $calon->number }}</div>
                        
                        <div class="candidate-img">
                            @if($calon->photo)
                                <img src="{{ asset('storage/' . $calon->photo) }}" alt="{{ $calon->chairman_name }}">
                            @else
                                <span>📷</span>
                            @endif
                        </div>
                        
                        <h3>Kandidat {{ $calon->number }} ({{ $calon->chairman_name }} & {{ $calon->vice_name }})</h3>
                        <p class="sub-title">Calon Pasangan Ketua & Wakil Ketua MPK</p>
                        
                        <div class="vision-preview">
                            <strong>Visi Utama:</strong>
                            "{{ Str::limit($calon->vision, 90) }}"
                        </div>
                        
                        <div class="btn-row">
                            <button type="button" class="btn-vm"
                                    onclick="event.stopPropagation(); openVM({{ $calon }})">
                                Visi & Misi
                            </button>
                            <button type="button" class="btn-pick" id="mpk-btn-{{ $calon->id }}"
                                    onclick="choose('mpk', {{ $calon->id }}, '{{ $calon->chairman_name }} & {{ $calon->vice_name }}')">
                                Pilih
                            </button>
                        </div>
                        
                        <input type="radio" name="mpk_candidate_id" value="{{ $calon->id }}"
                               id="mpk-radio-{{ $calon->id }}" class="hidden-radio">
                    </div>
                    @endforeach
                </div>
                <p class="error-note" id="mpk-err">Silakan pilih 1 kandidat MPK</p>
            </div>

            {{-- BAGIAN OSIS --}}
            <div class="section-block">
                <h2 class="section-title">Pemilihan Pasangan Ketua & Wakil Ketua OSIS</h2>
                <div class="cards-wrapper">
                    @foreach($osisCandidates as $calon)
                    <div class="card" id="osis-card-{{ $calon->id }}"
                         onclick="choose('osis', {{ $calon->id }}, '{{ $calon->chairman_name }} & {{ $calon->vice_name }}')">
                        
                        <div class="num-badge">{{ $calon->number }}</div>
                        
                        <div class="candidate-img">
                            @if($calon->photo)
                                <img src="{{ asset('storage/' . $calon->photo) }}" alt="{{ $calon->chairman_name }}">
                            @else
                                <span>📷</span>
                            @endif
                        </div>
                        
                        <h3>Kandidat {{ $calon->number }} ({{ $calon->chairman_name }} & {{ $calon->vice_name }})</h3>
                        <p class="sub-title">Calon Pasangan Ketua & Wakil Ketua OSIS</p>
                        
                        <div class="vision-preview">
                            <strong>Visi Utama:</strong>
                            "{{ Str::limit($calon->vision, 90) }}"
                        </div>
                        
                        <div class="btn-row">
                            <button type="button" class="btn-vm"
                                    onclick="event.stopPropagation(); openVM({{ $calon }})">
                                Visi & Misi
                            </button>
                            <button type="button" class="btn-pick" id="osis-btn-{{ $calon->id }}"
                                    onclick="choose('osis', {{ $calon->id }}, '{{ $calon->chairman_name }} & {{ $calon->vice_name }}')">
                                Pilih
                            </button>
                        </div>
                        
                        <input type="radio" name="osis_candidate_id" value="{{ $calon->id }}"
                               id="osis-radio-{{ $calon->id }}" class="hidden-radio">
                    </div>
                    @endforeach
                </div>
                <p class="error-note" id="osis-err">Silakan pilih 1 kandidat OSIS</p>
            </div>

            <div class="confirm-bar">
                <button type="button" class="confirm-btn" id="confirmMainBtn" onclick="openConfirm()" disabled>Konfirmasi Pilihan</button>
            </div>
        </form>

        <div class="footer">
            © 2026 E-Voting {{ $setting->school_name ?? 'SMA Negeri 3 Balikpapan' }} • Sistem E-Voting
        </div>
    </div>

    {{-- MODAL VISI MISI --}}
    <div id="vmModal" class="modal-wrap">
        <div class="modal-box">
            <h3 id="vmHead">Visi & Misi</h3>
            <div id="vmBody"></div>
            <div class="modal-actions">
                <button class="btn-close" onclick="closeVM()">Tutup</button>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI --}}
    <div id="cfModal" class="modal-wrap">
        <div class="modal-box" style="max-width: 440px;">
            <h3 style="text-align:center; font-size:1.25rem; color:#1e293b; margin-bottom:0.5rem;">Konfirmasi Pilihan</h3>
            <p style="text-align:center; color:#64748b; font-size:0.9rem; margin-bottom:1.25rem;">
                Pastikan pilihan di bawah sudah benar.<br>
                <strong style="color:#dc2626;">Setelah dikirim, suara tidak dapat diubah.</strong>
            </p>
            
            <div style="background:linear-gradient(135deg, #f0fdf4, #eef2ff); padding:1.25rem; border-radius:0.75rem; margin-bottom:1.5rem;">
                <p style="margin-bottom:0.75rem; font-size:0.95rem;">
                    <strong style="color:#047857;">MPK:</strong>
                    <span id="cfMpk" style="color:#1f2937; margin-left:0.5rem;">-</span>
                </p>
                <p style="font-size:0.95rem;">
                    <strong style="color:#4f46e5;">OSIS:</strong>
                    <span id="cfOsis" style="color:#1f2937; margin-left:0.5rem;">-</span>
                </p>
            </div>

            <div style="background:#fef3c7; border-left:3px solid #f59e0b; padding:0.75rem; border-radius:0 0.5rem 0.5rem 0; margin-bottom:1.5rem; font-size:0.85rem; color:#92400e;">
                ⚠️ Pilih "Kirim Suara" hanya jika sudah yakin dengan pilihan Anda.
            </div>

            <div class="modal-actions">
                <button class="btn-close" onclick="closeConfirm()" style="background:#f1f5f9; color:#475569;">
                    Batal
                </button>
                <button class="btn-send" onclick="submitForm()" style="background:linear-gradient(135deg, #4f46e5, #7c3aed); color:white;">
                    Kirim Suara
                </button>
            </div>
        </div>
    </div>

<script>
let picked = {
    mpk: { id: null, name: null },
    osis: { id: null, name: null }
};

function choose(type, id, name) {
    // Hapus pilihan sebelumnya
    if (picked[type].id) {
        document.getElementById(`${type}-card-${picked[type].id}`).classList.remove(`${type}-selected`);
        document.getElementById(`${type}-btn-${picked[type].id}`).classList.remove('mpk-active');
        document.getElementById(`${type}-btn-${picked[type].id}`).textContent = 'Pilih';
        document.getElementById(`${type}-radio-${picked[type].id}`).checked = false;
    }

    // Tetapkan pilihan baru
    picked[type] = { id, name };
    document.getElementById(`${type}-card-${id}`).classList.add(`${type}-selected`);
    document.getElementById(`${type}-btn-${id}`).classList.add('mpk-active');
    document.getElementById(`${type}-btn-${id}`).textContent = '✓ Terpilih';
    document.getElementById(`${type}-radio-${id}`).checked = true;
    document.getElementById(`${type}-err`).style.display = 'none';

    // Cek apakah keduanya sudah dipilih → aktifkan tombol utama
    const confirmBtn = document.getElementById('confirmMainBtn');
    if (picked.mpk.id && picked.osis.id) {
        confirmBtn.disabled = false;
    } else {
        confirmBtn.disabled = true;
    }
}

function openVM(calon) {
    document.getElementById('vmHead').textContent = 
        `Kandidat ${calon.number} — ${calon.chairman_name} & ${calon.vice_name}`;
    document.getElementById('vmBody').innerHTML = `
        <p><strong>Visi:</strong><br>${calon.vision}</p>
        <p><strong>Misi:</strong><br>${calon.mission.replace(/\n/g, '<br>')}</p>
        ${calon.programs ? `<p><strong>Program Kerja:</strong><br>${calon.programs.replace(/\n/g, '<br>')}</p>` : ''}
    `;
    document.getElementById('vmModal').classList.add('show');
}

function closeVM() {
    document.getElementById('vmModal').classList.remove('show');
}

function openConfirm() {
    let valid = true;
    if (!picked.mpk.id) {
        document.getElementById('mpk-err').style.display = 'block';
        valid = false;
    }
    if (!picked.osis.id) {
        document.getElementById('osis-err').style.display = 'block';
        valid = false;
    }
    if (!valid) return;

    document.getElementById('cfMpk').textContent = picked.mpk.name;
    document.getElementById('cfOsis').textContent = picked.osis.name;
    document.getElementById('cfModal').classList.add('show');
}

function closeConfirm() {
    document.getElementById('cfModal').classList.remove('show');
}

function submitForm() {
    document.getElementById('voteForm').submit();
}
</script>
</body>
</html>
@endsection