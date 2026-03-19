<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Permitimos que estos campos se llenen desde la API
    protected $fillable = ['title', 'description', 'is_completed']; 
}