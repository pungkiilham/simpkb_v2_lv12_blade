<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'password',
        'nama_lengkap',
        'role_id',
        'jabatan_id',
        'penguji_id',
        'active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'active' => 'boolean',
            'role_id' => 'integer',
            'jabatan_id' => 'integer',
            'penguji_id' => 'integer',
        ];
    }

    /**
     * Belongs to Role relation
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    /**
     * Belongs to Jabatan relation
     */
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id', 'id');
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Get user's role name
     */
    public function getRoleNameAttribute()
    {
        return $this->role ? $this->role->name : 'Tidak Ada Role';
    }

    /**
     * Get user's jabatan name
     */
    public function getJabatanNameAttribute()
    {
        return $this->jabatan ? $this->jabatan->name : 'Tidak Ada Jabatan';
    }

    /**
     * Get name attribute (alias for nama_lengkap)
     * For backward compatibility with code expecting 'name' attribute
     */
    public function getNameAttribute()
    {
        return $this->nama_lengkap;
    }

    /**
     * Check if user has a specific privilege for a menu.
     *
     * @param  int|string  $menuId   The menu ID
     * @param  string      $privilege  One of: view, add, edit, delete, export
     * @return bool
     */
    public function hasMenuPrivilege($menuId, string $privilege): bool
    {
        if (!$this->role) return false;
        $privileges = $this->role->privileges;
        if (!is_array($privileges)) return false;
        $menuKey = (string) $menuId;
        if (!isset($privileges[$menuKey])) return false;
        return !empty($privileges[$menuKey][$privilege]);
    }

    /**
     * Shorthand helpers for common privilege checks.
     */
    public function canView($menuId): bool
    {
        return $this->hasMenuPrivilege($menuId, 'view');
    }
    public function canAdd($menuId): bool
    {
        return $this->hasMenuPrivilege($menuId, 'add');
    }
    public function canEdit($menuId): bool
    {
        return $this->hasMenuPrivilege($menuId, 'edit');
    }
    public function canDelete($menuId): bool
    {
        return $this->hasMenuPrivilege($menuId, 'delete');
    }
    public function canExport($menuId): bool
    {
        return $this->hasMenuPrivilege($menuId, 'export');
    }
}
