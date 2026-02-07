<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // Agrega esta línea:
    protected $fillable = ['title', 'description'];
}
