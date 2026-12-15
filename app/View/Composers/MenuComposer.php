<?php

namespace App\View\Composers;

use App\Models\Menu;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class MenuComposer
{
    /**
     * Bind data ke view
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        $menus = collect();
        
        // Check if user is authenticated
        if (Auth::check()) {
            $user = Auth::user();
            
            // Get user's role_id
            $roleId = $user->role_id ?? null;
            
            if ($roleId) {
                // Get menu tree untuk role ini
                $menus = Menu::getMenuTree($roleId);
            } else {
                // Jika user tidak punya role, tampilkan semua menu (fallback)
                $menus = Menu::getMenuTree();
            }
        }
        
        $view->with('dynamicMenus', $menus);
    }
}
