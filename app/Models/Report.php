<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'type',
        'title',
        'description',
        'location',
        'incident_date',
        'image_path',
        'status',
        'admin_note',
        'received_at',
        'storage_location',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'received_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    // Satu laporan dapat memiliki banyak konfirmasi penemuan
    public function confirmations()
    {
        return $this->hasMany(Confirmation::class);
    }
}
