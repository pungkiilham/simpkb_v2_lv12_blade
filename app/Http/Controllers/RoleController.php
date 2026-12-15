<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Role::query();
        $currentUserRoleId = auth()->user()->role_id ?? null;

        // Filter: Hidden role hanya tampil untuk user yang punya role tersebut
        $query->where(function ($q) use ($currentUserRoleId) {
            $q->where('visible', true) // Role visible tampil untuk semua
              ->orWhere('id', $currentUserRoleId); // Hidden role hanya tampil untuk pemiliknya
        });

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%');
            });
        }

        // Filter by visibility
        if ($request->filled('visible')) {
            $query->where('visible', $request->visible);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('active', $request->status);
        }

        $roles = $query->orderBy('name', 'asc')->paginate(10);

        // Statistics
        $totalRoles = Role::count();
        $activeRoles = Role::where('active', 1)->count();
        $visibleRoles = Role::where('visible', 1)->count();

        return view('pages.pengaturanrole.index', compact(
            'roles',
            'totalRoles',
            'activeRoles',
            'visibleRoles'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Menu::active()->ordered()->get();
        $privilegeTypes = Menu::getPrivilegeTypes();

        return view('pages.pengaturanrole.create', compact('menus', 'privilegeTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:200|unique:roles,name',
            'visible' => 'required|boolean',
            'active' => 'required|boolean',
            'privileges' => 'nullable|array'
        ]);

        try {
            // Get the next ID manually since it's not auto-increment
            $nextId = DB::table('roles')->max('id') + 1;

            $menuIds = array_keys($request->input('privileges', []));

            $role = Role::create([
                'id' => $nextId,
                'name' => $request->name,
                'visible' => $request->visible,
                'active' => $request->active,
                'privileges' => $this->normalisePrivileges($request->input('privileges', []), $menuIds)
            ]);
            $role->menus()->sync($menuIds);

            return redirect()->route('pengaturanrole.index')
                ->with('success', 'Role berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan role: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $pengaturanrole)
    {
        // Load related users
        $pengaturanrole->load('users');

        // Load menus for better privilege display
        $menus = Menu::active()->ordered()->get();
        $privilegeTypes = Menu::getPrivilegeTypes();

        return view('pages.pengaturanrole.show', compact('pengaturanrole', 'menus', 'privilegeTypes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $pengaturanrole)
    {
        $pengaturanrole->load('menus');

        // Get parent menus dengan children relationship
        $menus = Menu::with('children')
            ->active()
            ->whereNull('parent_id')
            ->ordered()
            ->get();
        
        $privilegeTypes = Menu::getPrivilegeTypes();
        return view('pages.pengaturanrole.edit', compact('pengaturanrole', 'menus', 'privilegeTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $pengaturanrole)
    {
        $request->validate([
            'name' => 'required|string|max:200|unique:roles,name,' . $pengaturanrole->id,
            'visible' => 'required|boolean',
            'active' => 'required|boolean',
            'menus' => 'nullable|array',
            'menus.*' => 'exists:ms_menu,id',
            'privileges' => 'nullable|array',
            'privileges.*' => 'array',
            'privileges.*.view' => 'nullable|boolean',
            'privileges.*.add' => 'nullable|boolean',
            'privileges.*.edit' => 'nullable|boolean',
            'privileges.*.delete' => 'nullable|boolean',
            'privileges.*.export' => 'nullable|boolean',
        ]);

        try {
            // Update basic role info
            $pengaturanrole->update([
                'name' => $request->name,
                'visible' => $request->visible,
                'active' => $request->active,
                'privileges' => $this->normalisePrivileges(
                    $request->input('privileges', []),
                    $request->input('menus', [])
                ),
            ]);

            // Sync menus to role_menu table
            $menuIds = $request->input('menus', []);
            $pengaturanrole->menus()->sync($menuIds);

            return redirect()->route('pengaturanrole.index')
                ->with('success', 'Role berhasil diperbarui. Menu count: ' . count($menuIds));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui role: ' . $e->getMessage());
        }
    }

    /**
     * Simpan semua aksi setiap menu sebagai boolean. Checkbox yang tidak dikirim
     * tetap dicatat false agar JSON privileges selalu konsisten.
     */
    private function normalisePrivileges(array $submitted, array $menuIds = []): array
    {
        $types = array_keys(Menu::getPrivilegeTypes());
        $privileges = [];

        foreach (collect($menuIds)->unique()->filter()->values() as $menuId) {
            foreach ($types as $type) {
                $privileges[$menuId][$type] = filter_var(
                    data_get($submitted, $menuId . '.' . $type, false),
                    FILTER_VALIDATE_BOOLEAN
                );
            }
        }

        return $privileges;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $pengaturanrole)
    {
        try {
            // Check if role is being used by users
            if ($pengaturanrole->users()->count() > 0) {
                return redirect()->route('pengaturanrole.index')
                    ->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh ' . $pengaturanrole->users()->count() . ' user.');
            }

            $pengaturanrole->delete();

            return redirect()->route('pengaturanrole.index')
                ->with('success', 'Role berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('pengaturanrole.index')
                ->with('error', 'Gagal menghapus role: ' . $e->getMessage());
        }
    }

    /**
     * Toggle role active status.
     */
    public function toggleStatus(Request $request, Role $pengaturanrole)
    {
        try {
            $pengaturanrole->update([
                'active' => !$pengaturanrole->active
            ]);

            $status = $pengaturanrole->active ? 'diaktifkan' : 'dinonaktifkan';

            return redirect()->route('pengaturanrole.index')
                ->with('success', "Role {$pengaturanrole->name} berhasil {$status}.");
        } catch (\Exception $e) {
            return redirect()->route('pengaturanrole.index')
                ->with('error', 'Gagal mengubah status role: ' . $e->getMessage());
        }
    }
}
