<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErrorOccurrence extends Model
{
    use HasFactory;
    const UPDATED_AT = null;

    protected $fillable = [
        'signature_id',
        'occurred_at',
        'file',
        'line',
        'raw_message',
        'stacktrace',
        'request_url',
        'http_method',
        'user_id',
        'created_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];

    public function signature()
    {
        return $this->belongsTo(ErrorSignature::class, 'signature_id');
    }
}
