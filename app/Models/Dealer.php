<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dealer extends Model
{
    protected $fillable = ['name', 'address', 'city', 'region', 'default_courier', 'notes', 'is_active'];
}