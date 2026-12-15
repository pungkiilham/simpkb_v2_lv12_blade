<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'ms_menu';

    protected $fillable = [
        'parent_id',
        'name',
        'icon',
        'url',
        'order',
        'is_parent',
        'active',
    ];

    protected $casts = [
        'is_parent' => 'boolean',
        'active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Relasi ke parent menu (self-referencing)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    /**
     * Relasi ke children menu (self-referencing)
     */
    public function children(): HasMany
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    /**
     * Relasi many-to-many ke roles
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_menu', 'menu_id', 'role_id')
                    ->withTimestamps();
    }

    /**
     * Scope untuk hanya menu aktif
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope untuk parent menu (header groups)
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id')->orWhere('is_parent', true);
    }

    /**
     * Scope untuk child menu
     */
    public function scopeChilds($query)
    {
        return $query->whereNotNull('parent_id')->where('is_parent', false);
    }

    /**
     * Scope untuk ordering berdasarkan kolom order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Get menu tree dengan children (untuk role tertentu)
     * 
     * @param int|null $roleId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getMenuTree($roleId = null)
    {
        $query = self::with(['children' => function ($query) use ($roleId) {
            $query->active()->orderBy('order');
            
            if ($roleId) {
                $query->whereHas('roles', function ($q) use ($roleId) {
                    $q->where('roles.id', $roleId);
                });
            }
        }])
        ->whereNull('parent_id')
        ->active()
        ->orderBy('order');

        if ($roleId) {
            $query->whereHas('roles', function ($q) use ($roleId) {
                $q->where('roles.id', $roleId);
            });
        }

        return $query->get();
    }

    /**
     * Get all menus untuk role tertentu (flat array)
     * 
     * @param int $roleId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getMenusByRole($roleId)
    {
        return self::whereHas('roles', function ($query) use ($roleId) {
            $query->where('roles.id', $roleId);
        })
        ->active()
        ->orderBy('parent_id')
        ->orderBy('order')
        ->get();
    }

    /**
     * Get privilege types for this menu (kept for backward compatibility)
     */
    public static function getPrivilegeTypes()
    {
        return [
            'view' => 'Lihat',
            'add' => 'Tambah',
            'edit' => 'Edit',
            'delete' => 'Hapus',
            'export' => 'Export'
        ];
    }
}
