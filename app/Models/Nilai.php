<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'mapel_id',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'predikat',
        'keterangan',
        'semester',
        'tahun_ajaran'
    ];

    // ==========================
    //  EVENT -> HITUNG NILAI
    // ==========================
    protected static function boot()
    {
        parent::boot();

        // Hitung otomatis saat CREATE
        static::creating(function ($nilai) {
            $nilai->hitungNilaiAkhir();
        });

        // Hitung otomatis saat UPDATE
        static::updating(function ($nilai) {
            $nilai->hitungNilaiAkhir();
        });
    }

    // ==========================
    //  FUNGSI HITUNG NILAI
    // ==========================
    public function hitungNilaiAkhir()
    {
        // 30% tugas + 30% UTS + 40% UAS
        $this->nilai_akhir =
            ($this->nilai_tugas * 0.3) +
            ($this->nilai_uts * 0.3) +
            ($this->nilai_uas * 0.4);

        // Tentukan predikat
        if ($this->nilai_akhir >= 90) {
            $this->predikat = 'A';
            $this->keterangan = 'Sangat Baik';
        } elseif ($this->nilai_akhir >= 80) {
            $this->predikat = 'B';
            $this->keterangan = 'Baik';
        } elseif ($this->nilai_akhir >= 70) {
            $this->predikat = 'C';
            $this->keterangan = 'Cukup';
        } else {
            $this->predikat = 'D';
            $this->keterangan = 'Kurang';
        }
    }

    // ==========================
    //        RELASI
    // ==========================
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }
}
