<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'user_id',
        'proof_description',
        'proof_image',
        'status',
        'pickup_at',
    ];

    protected function casts(): array
    {
        return [
            'pickup_at' => 'datetime',
        ];
    }

    /// RELASI

    // Klaim diajukan oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Klaim ditujukan ke satu laporan
    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
