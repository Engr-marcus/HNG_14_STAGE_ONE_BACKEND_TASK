<?php

namespace App\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileModel extends Model
{
    protected $table = 'profiles';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id','name','gender','gender_probability','sample_size',
        'age','age_group','country_id','country_probability'
    ];

    public $timestamps = true;
}
