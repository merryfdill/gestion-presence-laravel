<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;
    protected $fillable = ['matricule', 'filiere_id'];

    public $timestamps = false;

    protected $primaryKey = 'id';

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }
}
