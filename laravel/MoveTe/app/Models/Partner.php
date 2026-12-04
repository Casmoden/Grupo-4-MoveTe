<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


#[Fillable(['user_id', 'description', 'image'])]
class Partner extends Model
{
    use HasFactory, SoftDeletes;

        public function user()
    {
        return $this->belongsTo(User::class);
    }

        public function getPathToImageAttribute()
    {
        return asset('storage/partners_images/' . $this->image);
    }
}
