<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Report;
use App\Models\User;

class Confirmation extends Model
{
    protected $fillable = [
        'report_id',
        'user_id',
        'proof_description',
        'proof_image',
        'status',
        'admin_note',
    ];

    // Konfirmasi terkait dengan satu laporan
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    // Konfirmasi dibuat oleh satu pengguna
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}