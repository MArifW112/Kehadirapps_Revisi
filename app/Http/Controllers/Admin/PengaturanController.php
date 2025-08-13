<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Exports\KaryawanExport;
use App\Exports\AbsensiExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Karyawan; // <-- TAMBAHKAN INI


class PengaturanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::all();
        return view('admin.pengaturan.index', compact('karyawans'));
    }
    public function gantiPasswordForm()
    {
        return view('admin.pengaturan.ganti_password');
    }


    public function gantiPasswordUpdate(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'new_password.min' => 'Password minimal 8 karakter.'
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai!');
        }

        if (Hash::check($request->new_password, $user->password)) {
            return back()->with('error', 'Password baru tidak boleh sama dengan password lama.');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    public function exportKaryawan()
    {
        return Excel::download(new KaryawanExport, 'data_karyawan.xlsx');
    }

    // [DIUBAH] Eksport Absensi sekarang membuat nama file dinamis
    public function exportAbsensi(Request $request)
    {
        // Ambil filter dari form
        $karyawanId = $request->query('karyawan_id');
        $tanggalDari = $request->query('tanggal_dari');
        $tanggalSampai = $request->query('tanggal_sampai');

        // --- Mulai Logika Pembuatan Nama File Dinamis ---
        $namaFile = 'rekap_absensi';

        // 1. Tambahkan nama karyawan jika filternya ada
        if ($karyawanId) {
            $karyawan = \App\Models\Karyawan::find($karyawanId);
            if ($karyawan) {
                // Mengganti spasi dengan underscore agar nama file aman
                $namaKaryawanClean = str_replace(' ', '_', $karyawan->nama_karyawan);
                $namaFile .= '_' . $namaKaryawanClean;
            }
        }

        // 2. Tambahkan rentang tanggal jika filternya ada
        if ($tanggalDari && $tanggalSampai) {
            $namaFile .= '_dari_' . $tanggalDari . '_sampai_' . $tanggalSampai;
        } elseif ($tanggalDari) {
            $namaFile .= '_mulai_' . $tanggalDari;
        } elseif ($tanggalSampai) {
            $namaFile .= '_sampai_' . $tanggalSampai;
        }

        // 3. Tambahkan ekstensi file
        $namaFile .= '.xlsx';
        // --- Selesai Logika Pembuatan Nama File ---

        // Panggil class Export dengan membawa data filter dan nama file baru
        return Excel::download(new AbsensiExport($karyawanId, $tanggalDari, $tanggalSampai), $namaFile);
    }
}
