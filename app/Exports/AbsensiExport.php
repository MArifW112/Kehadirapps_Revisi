<?php

namespace App\Exports;

use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AbsensiExport implements FromQuery, WithHeadings, WithMapping
{
    protected $karyawanId;
    protected $tanggalDari;
    protected $tanggalSampai;

    // Fungsi ini akan menerima filter dari controller
    public function __construct($karyawanId, $tanggalDari, $tanggalSampai)
    {
        $this->karyawanId = $karyawanId;
        $this->tanggalDari = $tanggalDari;
        $this->tanggalSampai = $tanggalSampai;
    }

    // Fungsi ini membangun query ke database berdasarkan filter
    public function query()
    {
        $query = Absensi::query()->with('karyawan'); // Ambil data absensi beserta data karyawannya

        // Jika ada filter karyawan_id, tambahkan ke query
        $query->when($this->karyawanId, function ($q) {
            return $q->where('karyawan_id', $this->karyawanId);
        });

        // Jika ada filter tanggal_dari, tambahkan ke query
        $query->when($this->tanggalDari, function ($q) {
            return $q->whereDate('tanggal', '>=', $this->tanggalDari);
        });

        // Jika ada filter tanggal_sampai, tambahkan ke query
        $query->when($this->tanggalSampai, function ($q) {
            return $q->whereDate('tanggal', '<=', $this->tanggalSampai);
        });

        return $query;
    }

    // Fungsi ini untuk membuat judul kolom di Excel
    public function headings(): array
    {
        return [
            'Nama Karyawan',
            'Tanggal',
            'Jam Masuk',
            'Jam Pulang',
            'Status'
        ];
    }

    // Fungsi ini untuk memetakan setiap baris data
    public function map($absensi): array
    {
        return [
            $absensi->karyawan->nama_karyawan ?? '-',
            $absensi->tanggal,
            $absensi->jam_masuk,
            $absensi->jam_pulang,
            $absensi->status,
        ];
    }
}
