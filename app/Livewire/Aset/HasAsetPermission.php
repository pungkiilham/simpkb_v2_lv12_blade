<?php

namespace App\Livewire\Aset;

/**
 * Cek privilege modul aset berbasis roles.privileges JSON (bukan hardcoded role),
 * supaya perubahan hak via Pengaturan Role langsung berlaku.
 * Menu: 32 grup, 33 aset tetap, 34 barang habis pakai, 35 mutasi, 36 archive.
 */
trait HasAsetPermission
{
    protected function asetPriv(int $menuId): array
    {
        $role = auth()->user()->role ?? null;
        $p = $role ? ($role->privileges[(string) $menuId] ?? []) : [];
        return is_array($p) ? $p : [];
    }

    public function canWrite(int $menuId = 33): bool
    {
        $p = $this->asetPriv($menuId);
        return !empty($p['add']) && !empty($p['edit']);
    }

    public function canDelete(int $menuId = 33): bool
    {
        return !empty($this->asetPriv($menuId)['delete']);
    }
}
