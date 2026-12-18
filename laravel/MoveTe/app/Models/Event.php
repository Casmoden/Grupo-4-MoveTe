<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


#[Fillable(['title', 'description', 'date', 'hour', 'local', 'distance'])]
class Event extends Model
{
    use HasFactory, SoftDeletes;
    public function participations()
    {
        return $this->hasMany(Participation::class);
    }
}
