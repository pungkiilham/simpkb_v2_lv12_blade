<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Pertanyaan IKM (Formulir) — dinamis ala Google Form.
 * tipe: emoji_rating (1-4) | skala (1-5) | pilihan_ganda (opsi JSON) | text | paragraf.
 */
class IkmPertanyaan extends Model
{
    protected $table = 'ikm_pertanyaans';

    protected $fillable = [
        'pertanyaan',
        'tipe',
        'opsi',
        'wajib',
        'status',
        'urutan',
    ];

    protected $casts = [
        'opsi' => 'array',
        'wajib' => 'boolean',
    ];

    public function jawaban(): HasMany
    {
        return $this->hasMany(SurveyJawaban::class, 'ikm_pertanyaan_id');
    }

    public function getTipeLabelAttribute(): string
    {
        return match ($this->tipe) {
            'emoji_rating' => 'Emoji Rating (1-5)',
            'skala' => 'Skala Angka (1-5)',
            'pilihan_ganda' => 'Pilihan Ganda',
            'text' => 'Teks Singkat',
            'paragraf' => 'Teks Paragraf',
            default => $this->tipe,
        };
    }

    /** Jumlah nilai maksimum untuk tipe rating (0 = bukan rating). */
    public function getMaxNilai(): int
    {
        return match ($this->tipe) {
            // 22 Des 2026: emoji rating 5 tingkat (Sangat Kurang s.d. Sangat Baik);
            // data lama berskala 1-4 tetap valid (di bawah max baru).
            'emoji_rating' => 5,
            'skala' => 5,
            'pilihan_ganda' => max(1, count($this->opsi ?? [])),
            default => 0,
        };
    }

    public function isRating(): bool
    {
        return in_array($this->tipe, ['emoji_rating', 'skala', 'pilihan_ganda'], true);
    }
}
