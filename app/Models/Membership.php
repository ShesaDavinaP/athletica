<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Membership extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'package_name',
        'price',
        'duration',
        'start_date',
        'end_date',
        'description',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
