<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


#[Fillable(['user_id', 'name', 'email','image'])]
class Sponsor extends Model
{
    use HasFactory, SoftDeletes;

        public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPathToImageAttribute()
    {
        if ($this->image) {
            return asset('storage/sponsors_images/' . $this->image);
        } else {
            return asset('img/default.jpg');
        }
    }
}
