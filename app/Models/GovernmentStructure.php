<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernmentStructure extends Model
{
    protected $fillable = ['name', 'position', 'image', 'bio', 'contact'];
}
