<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Element extends Model
{
    public function characters()
    {
        return $this->hasMany(Character::class);
    }
}
