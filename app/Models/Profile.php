<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    // use HasUuid;

    protected $fillable = [
        'id',
        'name',
        'gender',
        'gender_probability',
        'sample_size',
        'age',
        'age_group',
        'country_id',
        'country_probability',
    ];
}
