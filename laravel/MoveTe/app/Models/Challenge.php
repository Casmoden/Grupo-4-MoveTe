<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


#[Fillable(['name', 'todo', 'category', 'difficulty', 'description', 'duration'])]
class Challenge extends Model
{
    use HasFactory, SoftDeletes;
}
