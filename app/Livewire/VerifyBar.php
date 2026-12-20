<?php

namespace App\Livewire;

use Livewire\Component;

/**
 * Island Livewire M2 (v2.1): tombol Verifikasi / Batalkan pada rekap uji.
 * Menggantikan dua <button> + handler SweetAlert/fetch di components/rekapuji.blade.php.
 *
 * Logika bisnis TIDAK diduplikasi: komponen memanggil method controller yang sudah ada
 * (PengujianController::verifikasi / ::cancel_sync) lewat Request::create sehingga
 * satu-satunya sumber kebenaran tetap di controller (refactor ke service = cleanup M5).
 * Konfirmasi memakai wire:confirm (native, tanpa SweetAlert); status proses memakai
 * wire:loading sehingga user melihat aktivitas tanpa overlay yang membekukan halaman.
 */
class VerifyBar extends Component
{
    public $pengujian;
    public $canVerify = false;
    public $canCancel = false;

    public $message = null;
    public $messageType = 'success';

    public function mount($pengujian, $canVerify = false, $canCancel = false)
    {
        $this->pengujian = $pengujian;
        $this->canVerify = $canVerify;
        $this->canCancel = $canCancel;
    }

    public function verify()
    {
        $this->callEndpoint('/pengujian/' . $this->pengujian->id . '/verifikasi', [], 'verifikasi');
    }

    public function cancel()
    {
        $this->callEndpoint('/pengujian/cancel-sync', ['id' => $this->pengujian->id], 'cancel_sync');
    }

    private function callEndpoint(string $uri, array $params, string $method)
    {
        $this->message = null;

        $request = \Illuminate\Http\Request::create($uri, 'POST', $params);
        $controller = app(\App\Http\Controllers\PengujianController::class);
        $response = $controller->{$method}($request, $this->pengujian->id);

        $status = $response->getStatusCode();
        $data = $response->getData(true); // paksa array (tanpa arg bisa mengembalikan stdClass)
        $this->message = is_array($data) ? ($data['message'] ?? '(tanpa pesan)') : (string) $data;
        $this->messageType = $status < 400 ? 'success' : 'error';

        if ($status < 400) {
            $pg = \App\Models\Pengujian::find($this->pengujian->id);
            $this->pengujian = $pg;
            $verified = !empty($pg->pic_verifikator);
            $this->canCancel = $verified;
            $this->canVerify = $this->canVerify && !$verified;
        }
    }

    public function render()
    {
        return view('livewire.verify-bar');
    }
}
