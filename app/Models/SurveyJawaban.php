<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu jawaban per (response, pertanyaan) formulir IKM dinamis.
 * jawaban_nilai: integer 1..max untuk tipe rating (emoji/skala/pilihan ganda).
 * jawaban_teks: isi teks/paragraf (atau null untuk rating).
 */
class SurveyJawaban extends Model
{
    protected $fillable = [
        'survey_response_id',
        'ikm_pertanyaan_id',
        'jawaban_nilai',
        'jawaban_teks',
    ];

    public function response(): BelongsTo
    {
        return $this->belongsTo(SurveyResponse::class, 'survey_response_id');
    }

    public function pertanyaan(): BelongsTo
    {
        return $this->belongsTo(IkmPertanyaan::class, 'ikm_pertanyaan_id');
    }
}
