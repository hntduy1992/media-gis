<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    public $fillable = ['title', 'href', 'icon', 'parent_id', 'is_group', 'permission'];
}
