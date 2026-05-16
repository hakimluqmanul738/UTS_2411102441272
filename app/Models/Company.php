<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'address',
        'contact_person',
        'phone',
        'email',
    ];

    public function internships(): HasMany
    {
        return $this->hasMany(Internship::class);
    }
}
