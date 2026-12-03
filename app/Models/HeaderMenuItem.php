<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HeaderMenuItem extends Model
{
    use SoftDeletes;

    protected $fillable = ['label', 'url', 'open_in_new_tab', 'is_active', 'display_order'];

    protected $casts = ['open_in_new_tab' => 'boolean', 'is_active' => 'boolean', 'display_order' => 'integer'];
}
