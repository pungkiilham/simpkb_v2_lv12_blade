<?php

namespace App\Http\Controllers;

class SystemController extends Controller
{
    // Shell Blade + island Livewire (pola terbukti: full-page component
    // tanpa layout jatuh ke default View [app] yang tidak ada).

    /** Halaman Monitor Server (menu 40, read-only). */
    public function monitor()
    {
        return view('livewire.system.shells.server-monitor');
    }
}
