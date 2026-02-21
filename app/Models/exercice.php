<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class exercice extends Model
{
    use HasFactory;
protected $primaryKey='exercice_id';
    protected $fillable=[
    'exercise_name',
    'categorie',
    'description',
    'image_url',
    'video_url',
    ];
}
