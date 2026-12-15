<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisBahanBakar extends Model
{
    use HasFactory;

    public static function get_key_value()
    {
        $data = JenisBahanBakar::orderBy('id', 'asc')
            ->get();
        $obj = [];
        foreach ($data as $k => $v) {
            $obj[$v->id] = $v;
        }
        return $obj;
    }
}
