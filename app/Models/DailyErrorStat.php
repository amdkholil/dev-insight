<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyErrorStat extends Model
{
    use HasFactory;
    protected $fillable = [
        'signature_id',
        'date',
        'total',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function signature()
    {
        return $this->belongsTo(ErrorSignature::class, 'signature_id');
    }
}
