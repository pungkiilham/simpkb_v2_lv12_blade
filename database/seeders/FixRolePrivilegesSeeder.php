<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Role;

class FixRolePrivilegesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fix double-encoded privileges data
        $roles = DB::table('roles')->get();

        foreach ($roles as $role) {
            if (!empty($role->privileges)) {
                $privileges = $role->privileges;

                // Check if it's double-encoded (starts with quote and has escaped quotes)
                if (is_string($privileges) && strpos($privileges, '\\"') !== false) {
                    // Try to decode twice
                    $decoded = json_decode($privileges, true);
                    if (is_string($decoded)) {
                        $doubleDecoded = json_decode($decoded, true);
                        if (is_array($doubleDecoded)) {
                            // Convert string "true"/"false" to boolean
                            $this->convertStringBooleans($doubleDecoded);

                            DB::table('roles')
                                ->where('id', $role->id)
                                ->update(['privileges' => json_encode($doubleDecoded)]);

                            echo "Fixed role {$role->id} ({$role->name}) - removed double encoding\n";
                        }
                    }
                } else {
                    // Check if values are string booleans and convert them
                    $decoded = json_decode($privileges, true);
                    if (is_array($decoded)) {
                        $needsUpdate = $this->convertStringBooleans($decoded);
                        if ($needsUpdate) {
                            DB::table('roles')
                                ->where('id', $role->id)
                                ->update(['privileges' => json_encode($decoded)]);

                            echo "Fixed role {$role->id} ({$role->name}) - converted string booleans\n";
                        }
                    }
                }
            }
        }
    }

    /**
     * Convert string "true"/"false" to boolean values
     */
    private function convertStringBooleans(&$array): bool
    {
        $changed = false;

        foreach ($array as $menuId => &$menu) {
            if (is_array($menu)) {
                foreach ($menu as $privilege => &$value) {
                    if ($value === "true") {
                        $value = true;
                        $changed = true;
                    } elseif ($value === "false") {
                        $value = false;
                        $changed = true;
                    }
                }
            }
        }

        return $changed;
    }
}
