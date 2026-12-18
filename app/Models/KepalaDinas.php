<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KepalaDinas extends Model
{
    use HasFactory;
    protected $table = 'kepaladinas';
    protected $primaryKey = 'idx';
    public $timestamps = false;
    protected $guarded = ['id']; // P0 fix 15-12-2026: was [] (mass-assignment risk)
}
