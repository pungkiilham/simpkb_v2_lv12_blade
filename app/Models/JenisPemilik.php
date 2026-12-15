<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPemilik extends Model
{
    use HasFactory;

    public static function get_all()
    {
        $data = JenisPemilik::where(['active' => 1])
            ->orderBy('name', 'asc')
            ->get();
        return $data;
    }

    public static function get_key_value()
    {
        $data = JenisPemilik::where(['active' => 1])
            ->orderBy('name', 'asc')
            ->get();
        $kv = [];
        foreach ($data as $k => $v) {
            $kv[$v->id] = $v->name;
        }
        return $kv;
    }
}
