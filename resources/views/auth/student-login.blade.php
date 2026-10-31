@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="w-full max-w-md px-6 py-8 bg-white rounded-2xl shadow-xl">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Selamat Datang di Portal E-Voting</h1>
            <p class="text-gray-500 mt-2">Pemilihan Ketua & Wakil Ketua OSIS & MPK Periode {{ $setting->period }}</p>
        </div>

        @if(session('error'))
            <div class="mb-4 p-3 bg-red-50 text-red-600 rounded-lg text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('student.login.submit') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NOMOR INDUK SISWA (NIS)</label>
                    <input type="text" name="nis" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500"
                        placeholder="Masukkan NIS Anda">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">TOKEN PEMILIHAN</label>
                    <div class="relative">
                        <input type="password" name="token" id="token" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500"
                            placeholder="Masukkan Token Anda">
                        <button type="button" onclick="document.getElementById('token').type = document.getElementById('token').type === 'password' ? 'text' : 'password'"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">👁</button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    Masuk & Mulai Voting
                </button>
            </div>
        </form>

        <p class="mt-6 text-center text-sm text-amber-600">
            ⚠️ Pastikan NIS dan Token diisi dengan benar.<br>
            Anda hanya berhak memberikan suara sebanyak satu kali.
        </p>
    </div>
</div>
@endsection