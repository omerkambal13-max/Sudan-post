<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipmentStatus extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name_ar', 'name_en', 'is_final', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_final' => 'boolean', 'is_active' => 'boolean'];
    }
}
