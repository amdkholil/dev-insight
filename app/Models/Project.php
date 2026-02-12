<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug'];

    public function environments()
    {
        return $this->hasMany(Environment::class);
    }

    public function errorSignatures()
    {
        return $this->hasMany(ErrorSignature::class);
    }

    public function ingestionStates()
    {
        return $this->hasMany(IngestionState::class);
    }
}
