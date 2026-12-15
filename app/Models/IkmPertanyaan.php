<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IkmPertanyaan extends Model
{
    protected $table = 'ikm_pertanyaans';

    protected $fillable = [
        'pertanyaan',
        'tipe',
        'status',
        'urutan',
    ];

    public function getTipeLabelAttribute(): string
    {
        return match ($this->tipe) {
            'emoji_rating' => 'Emoji Rating',
            'text'         => 'Teks Bebas',
            default        => $this->tipe,
        };
    }
}
