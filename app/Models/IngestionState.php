<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IngestionState extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'environment_id',
        'file_path',
        'last_offset',
        'last_read_at',
    ];

    protected $casts = [
        'last_read_at' => 'datetime',
        'last_offset' => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function environment()
    {
        return $this->belongsTo(Environment::class);
    }
}
