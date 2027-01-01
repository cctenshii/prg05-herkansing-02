<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Character extends Model
{
    protected $fillable = [
        'name',
        'region',
        'weapon',
        'element_id',
        'image',
        'created_by',
    ];

    public function element(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Element::class);
    }

    public function creator(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}

