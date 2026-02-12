<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErrorSignature extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'environment_id',
        'fingerprint_hash',
        'exception_class',
        'normalized_message',
        'example_file',
        'example_line',
        'example_stacktrace',
        'first_seen_at',
        'last_seen_at',
        'total_occurrences',
        'status',
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
        'total_occurrences' => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function environment()
    {
        return $this->belongsTo(Environment::class);
    }

    public function occurrences()
    {
        return $this->hasMany(ErrorOccurrence::class, 'signature_id');
    }

    public function dailyStats()
    {
        return $this->hasMany(DailyErrorStat::class, 'signature_id');
    }
}
