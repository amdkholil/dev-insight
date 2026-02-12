<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Environment extends Model
{
    use HasFactory;
    protected $fillable = ['project_id', 'name'];

    public function project()
    {
        return $this->belongsTo(Project::class);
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
