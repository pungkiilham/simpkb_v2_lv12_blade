<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'no_telepon',
        'kecepatan_pelayanan',
        'keramahan_petugas',
        'kebersihan_fasilitas',
        'saran_masukan',
    ];

    /** Jawaban dinamis per pertanyaan (skema baru; kolom lama = data historis). */
    public function jawaban()
    {
        return $this->hasMany(\App\Models\SurveyJawaban::class, 'survey_response_id');
    }
}
