<?php

namespace App\Livewire;

use App\Support\ImageCompressor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

/**
 * Island Livewire M2 (v2.1): kartu upload foto pengujian.
 * Menggantikan components/foto.blade.php + form/JQuery-nya.
 * - Upload 4 foto via Livewire (progress native), validasi server-side.
 * - Saat disimpan: compress+resize <=300px (ImageCompressor, kebijakan owner 18 Des 2026),
 *   HEIC/heif disimpan apa adanya + log (GD server tak bisa decode).
 * - Simpan per-klik (bukan per-field), preview dari kolom pengujians.
 */
class FotoCard extends Component
{
    use WithFileUploads;

    public $pengujian;          // model Pengujian (prop Livewire; di-refresh tiap save)
    public $isEditable = true;

    public $fotoDepan;
    public $fotoBelakang;
    public $fotoKanan;
    public $fotoKiri;

    public $message = null;
    public $messageType = 'success';

    private const FIELDS = [
        'foto_depan' => 'fotoDepan',
        'foto_belakang' => 'fotoBelakang',
        'foto_kanan' => 'fotoKanan',
        'foto_kiri' => 'fotoKiri',
    ];

    public function mount($pengujian, $isEditable = true)
    {
        $this->pengujian = $pengujian;
        $this->isEditable = $isEditable;
    }

    public function updated($propertyName)
    {
        if (!in_array($propertyName, array_values(self::FIELDS), true)) {
            return;
        }
        $this->validate([
            $propertyName => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480',
        ]);
    }

    public function save()
    {
        if (!$this->isEditable) {
            return;
        }

        $this->validate([
            'fotoDepan' => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480',
            'fotoBelakang' => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480',
            'fotoKanan' => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480',
            'fotoKiri' => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480',
        ]);

        $pg = \App\Models\Pengujian::find($this->pengujian->id);
        if (!$pg) {
            $this->message = 'Data pengujian tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        $saved = 0;
        foreach (self::FIELDS as $column => $prop) {
            if (!$this->{$prop}) {
                continue;
            }
            $tmp = $this->{$prop}->getRealPath();
            $norm = ImageCompressor::normalizeForUpload($tmp, $this->{$prop}->getMimeType());
            if ($norm !== null) {
                $ext = $norm['ext'];
                $contents = $norm['contents'];
            } else {
                $ext = strtolower($this->{$prop}->getClientOriginalExtension()) ?: 'bin';
                $contents = (string) file_get_contents($tmp);
                \Log::info('Foto upload Livewire: format tidak bisa dikompres GD, simpan apa adanya', [
                    'field' => $column,
                    'pengujian_id' => $pg->id,
                ]);
            }
            $filename = Str::slug(pathinfo($this->{$prop}->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . time() . '-' . $column . '.' . $ext;
            Storage::disk('public')->put('pengujian_photos/' . $pg->id . '/' . $filename, $contents);
            $pg->{$column} = 'storage/pengujian_photos/' . $pg->id . '/' . $filename;
            $this->reset($prop);
            $saved++;
        }

        if ($saved === 0) {
            $this->message = 'Belum ada foto baru yang dipilih.';
            $this->messageType = 'error';
            return;
        }

        $pg->save();
        $this->pengujian = $pg->fresh();
        $this->message = $saved . ' foto berhasil diupload dan disimpan.';
        $this->messageType = 'success';
    }

    public function render()
    {
        return view('livewire.foto-card', [
            'pg' => $this->pengujian,
        ]);
    }
}
