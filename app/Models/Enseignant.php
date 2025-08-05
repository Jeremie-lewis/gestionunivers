<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'department',
        'position',
        'specialization',
    ];

    //Relation avec users
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
