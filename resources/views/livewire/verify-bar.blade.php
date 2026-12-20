<div class="flex flex-wrap items-center gap-2">
    @if ($message)
        <div class="w-full rounded-lg px-3 py-2 text-sm border mb-1
            {{ $messageType === 'success' ? 'bg-green-50 text-green-700 border-green-300' : 'bg-red-50 text-red-700 border-red-300' }}">
            {{ $message }}
        </div>
    @endif

    <button type="button" wire:click="verify"
        wire:confirm="Apakah Anda yakin ingin memverifikasi hasil pengujian ini? Tindakan ini tidak dapat dibatalkan."
        wire:loading.attr="disabled" @disabled(!$canVerify)
        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white rounded-lg bg-gradient-to-r from-emerald-600 to-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span wire:loading.remove wire:target="verify">Verifikasi</span>
        <span wire:loading wire:target="verify">Memproses…</span>
    </button>

    <button type="button" wire:click="cancel"
        wire:confirm="Batalkan verifikasi pengujian ini? Data yang sudah tersinkron ke sistem eksternal akan dihapus dan status kembali ke Berlangsung."
        wire:loading.attr="disabled" @disabled(!$canCancel)
        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-red-600 to-red-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
        </svg>
        <span wire:loading.remove wire:target="cancel">Batalkan</span>
        <span wire:loading wire:target="cancel">Memproses…</span>
    </button>
</div>
