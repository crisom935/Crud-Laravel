<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    // Permitimos que estos dos campos se llenen desde un formulario
    protected $fillable = ['title', 'description'];
}
