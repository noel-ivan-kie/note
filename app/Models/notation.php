<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class notation extends Model
{
    use HasFactory;
    protected $table = 'notations';
    protected $fillable = [
        'donneur_id',
        'receveur_id',
        'points_donnees',
    ];
    protected $casts = [
        'points_donnes' => 'integer',
    ];
    public function donneur()
    {
        return $this->belongsTo(User::class, 'donneur_id');
    }

    public function receveur()
    {
        return $this->belongsTo(User::class, 'receveur_id');
    }
}
