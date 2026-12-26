<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Item playlist video layar antrian (/antrian) — 26 Des 2026.
 * tipe 'link'   → url (YouTube watch/youtu.be/embed, atau URL file video/iframe lain)
 * tipe 'upload' → file_path relatif disk public (storage/app/public/videos_antrian)
 */
class VideoAntrian extends Model
{
    protected $table = 'video_antrians';

    protected $fillable = [
        'tipe',
        'url',
        'file_path',
        'judul',
        'aktif',
        'urutan',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    /** URL publik untuk tipe upload. */
    public function fileUrl(): ?string
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }
}
