<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuType extends Model
{
    protected $fillable = ['name', 'slug'];

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}
