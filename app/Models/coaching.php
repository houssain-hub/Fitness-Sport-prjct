<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class coaching extends Model
{
    use HasFactory;
    protected $fillable=[
        'nom_patient',
        'telephone',
        'email',
        'coach',
        'Weight',
        'Height',
        'age',
        ];
}
