@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-50 to-emerald-100">
    <div class="w-full max-w-md px-6 py-10 bg-white rounded-2xl shadow-xl text-center">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-4xl text-green-600">✓</span>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Suara Berhasil Dikirim!</h1>
        <p class="text-gray-500 mb-6">Terima kasih atas partisipasi Anda dalam Pemilihan OSIS & MPK<br>{{ $setting->school_name }}</p>
        
        <div class="bg-green-50 p-4 rounded-lg mb-6">
            <p class="text-green-700 text-sm">Terima kasih telah menyuarakan hak pilih secara jujur & adil.</p>
        </div>

        <p class="text-sm text-gray-400 mb-4">Anda akan dialihkan ke halaman login...</p>
        <div class="w-full bg-gray-100 rounded-full h-2 mb-6">
            <div id="progressBar" class="bg-green-500 h-2 rounded-full transition-all duration-100" style="width: 0%"></div>
        </div>

        <a href="{{ route('student.login') }}" class="text-indigo-600 hover:underline">Kembali ke Halaman Login</a>
    </div>
</div>

<script>
    let width = 0;
    const bar = document.getElementById('progressBar');
    const timer = setInterval(() => {
        width += 2;
        bar.style.width = width + '%';
        if (width >= 100) {
            clearInterval(timer);
            window.location.href = "{{ route('student.login') }}";
        }
    }, 100);
</script>
@endsection