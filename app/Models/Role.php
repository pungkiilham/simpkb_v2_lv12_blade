<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'name',
        'visible',
        'active',
        'privileges',
    ];

    protected $casts = [
        'visible' => 'boolean',
        'active' => 'boolean',
    ];

    /**
     * Get the privileges attribute with proper decoding
     */
    public function getPrivilegesAttribute($value)
    {
        if (is_null($value) || $value === '') {
            return [];
        }

        // Handle if already an array
        if (is_array($value)) {
            return $value;
        }

        // Try to decode JSON
        $decoded = json_decode($value, true);

        // If first decode fails or returns string, try double decode for legacy data
        if (is_string($decoded)) {
            $doubleDecoded = json_decode($decoded, true);
            return is_array($doubleDecoded) ? $doubleDecoded : [];
        }

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Set the privileges attribute with proper encoding
     */
    public function setPrivilegesAttribute($value)
    {
        if (is_null($value)) {
            $this->attributes['privileges'] = null;
            return;
        }

        if (is_array($value)) {
            $this->attributes['privileges'] = json_encode($value);
            return;
        }

        // If it's already a string, store as is
        $this->attributes['privileges'] = $value;
    }

    /**
     * Users that have this role
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'id');
    }

    /**
     * Menus yang dapat diakses oleh role ini
     */
    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'role_menu', 'role_id', 'menu_id')
                    ->withTimestamps()
                    ->orderBy('order');
    }
}
