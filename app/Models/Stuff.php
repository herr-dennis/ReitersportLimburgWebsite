<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stuff extends Model
{
    protected $table = 'stuff';
    protected $primaryKey = 'id';

    protected $fillable = [
        'admins'
    ];
}
