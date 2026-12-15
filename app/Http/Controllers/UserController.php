<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = User::with(['role', 'jabatan']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('active', $request->status);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Hanya tampilkan role yang visible di dropdown filter
        $roles = Role::where('visible', true)->orderBy('name')->get();
        $jabatans = Jabatan::orderBy('name')->get();

        return view('pages.pengaturanuser.index', compact('users', 'roles', 'jabatans'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        // Hanya tampilkan role yang visible (tidak hidden)
        $roles = Role::where('visible', true)->orderBy('name')->get();
        $jabatans = Jabatan::orderBy('name')->get();

        return view('pages.pengaturanuser.create', compact('roles', 'jabatans'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'nama_lengkap' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
            'jabatan_id' => 'required|exists:jabatans,id',
            'penguji_id' => 'nullable|integer',
            'active' => 'boolean',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role tidak valid.',
            'jabatan_id.required' => 'Jabatan wajib dipilih.',
            'jabatan_id.exists' => 'Jabatan tidak valid.',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'nama_lengkap' => $request->nama_lengkap,
            'role_id' => $request->role_id,
            'jabatan_id' => $request->jabatan_id,
            'penguji_id' => $request->penguji_id,
            'active' => $request->has('active') ? 1 : 0,
        ]);

        return redirect()->route('pengaturanuser.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $pengaturanuser)
    {
        $pengaturanuser->load(['role', 'jabatan']);
        return view('pages.pengaturanuser.show', ['user' => $pengaturanuser]);
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $pengaturanuser)
    {
        // Hanya tampilkan role yang visible (tidak hidden)
        $roles = Role::where('visible', true)->orderBy('name')->get();
        $jabatans = Jabatan::orderBy('name')->get();

        return view('pages.pengaturanuser.edit', ['user' => $pengaturanuser, 'roles' => $roles, 'jabatans' => $jabatans]);
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $pengaturanuser)
    {
        $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($pengaturanuser->id),
            ],
            'password' => 'nullable|string|min:6|confirmed',
            'nama_lengkap' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
            'jabatan_id' => 'required|exists:jabatans,id',
            'penguji_id' => 'nullable|integer',
            'active' => 'boolean',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role tidak valid.',
            'jabatan_id.required' => 'Jabatan wajib dipilih.',
            'jabatan_id.exists' => 'Jabatan tidak valid.',
        ]);

        $updateData = [
            'username' => $request->username,
            'nama_lengkap' => $request->nama_lengkap,
            'role_id' => $request->role_id,
            'jabatan_id' => $request->jabatan_id,
            'penguji_id' => $request->penguji_id,
            'active' => $request->has('active') ? 1 : 0,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $pengaturanuser->update($updateData);

        return redirect()->route('pengaturanuser.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $pengaturanuser)
    {
        // Prevent deletion of own account
        if ($pengaturanuser->id === auth()->id()) {
            return redirect()->route('pengaturanuser.index')
                ->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $pengaturanuser->delete();

        return redirect()->route('pengaturanuser.index')
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Toggle user status (active/inactive)
     */
    public function toggleStatus(User $pengaturanuser)
    {
        // Prevent deactivating own account
        if ($pengaturanuser->id === auth()->id()) {
            return redirect()->route('pengaturanuser.index')
                ->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }

        $pengaturanuser->update(['active' => !$pengaturanuser->active]);

        $status = $pengaturanuser->active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('pengaturanuser.index')
            ->with('success', "User berhasil {$status}.");
    }
}