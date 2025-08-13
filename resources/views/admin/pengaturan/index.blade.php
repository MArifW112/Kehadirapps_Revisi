@extends('layouts.admin')

@section('title', 'Pengaturan Admin')

@section('content')
<div class="bg-white/95 p-8 rounded-2xl shadow-xl max-w-3xl mx-auto animate-fade-in-move border border-blue-50">
    <h2 class="text-2xl font-extrabold text-blue-700 mb-7 tracking-tight flex items-center gap-2">
        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" />
        </svg>
        Pengaturan Sistem
    </h2>

    {{-- Card Ganti Password --}}
    <div class="mb-8 p-6 rounded-xl bg-blue-50 border border-blue-100 shadow-sm">
        <div class="flex items-center gap-4 mb-3">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 15v2m0-6v2m6 5V9a6 6 0 10-12 0v8a2 2 0 002 2h8a2 2 0 002-2z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="text-lg font-bold text-blue-700">Ganti Password Admin</span>
        </div>
        <p class="text-sm text-blue-700 mb-3">Pastikan gunakan password yang aman. Fitur ganti password admin secara langsung dari sini.</p>
        <a href="{{ route('admin.pengaturan.ganti-password') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-bold shadow transition text-sm">Ganti Password</a>
    </div>

    {{-- Card Export Data Karyawan --}}
    <div class="mb-4 p-6 rounded-xl bg-yellow-50 border border-yellow-100 shadow-sm">
        <div class="flex items-center gap-4 mb-3">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M16 17v1a3 3 0 01-3 3H7a3 3 0 01-3-3V7a3 3 0 013-3h6a3 3 0 013 3v1m3 8l-4-4m0 0l4-4m-4 4h12" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="text-lg font-bold text-yellow-700">Export Data Karyawan</span>
        </div>
        <p class="text-sm text-yellow-700 mb-3">Download seluruh data karyawan ke format Excel atau CSV.</p>
        <a href="{{ route('admin.pengaturan.export_karyawan') }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-5 py-2 rounded-lg font-bold shadow transition text-sm">
            Export Data
        </a>
    </div>

 {{-- [DIUBAH] Card Export Data Absensi sekarang menjadi form filter --}}
 <div class="mb-2 p-6 rounded-xl bg-green-50 border border-green-100 shadow-sm">
    <div class="flex items-center gap-4 mb-3">
        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 11l5 5 5-5M12 4v12" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="text-lg font-bold text-green-700">Export Data Absensi</span>
    </div>
    <p class="text-sm text-green-700 mb-4">Download riwayat absensi berdasarkan filter karyawan dan tanggal.</p>

    <form action="{{ route('admin.pengaturan.export_absensi') }}" method="GET">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            {{-- Filter Karyawan --}}
            <div>
                <label for="karyawan_id" class="block text-sm font-medium text-gray-700 mb-1">Karyawan</label>
                <select name="karyawan_id" id="karyawan_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                    <option value="">-- Semua Karyawan --</option>
                    @foreach($karyawans as $karyawan)
                        <option value="{{ $karyawan->id }}">{{ $karyawan->nama_karyawan }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Tanggal Mulai --}}
            <div>
                <label for="tanggal_dari" class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" id="tanggal_dari" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
            </div>

            {{-- Filter Tanggal Selesai --}}
            <div>
                <label for="tanggal_sampai" class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" id="tanggal_sampai" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
            </div>
        </div>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg font-bold shadow transition text-sm">
            Download Rekap
        </button>
    </form>
</div>
@endsection
