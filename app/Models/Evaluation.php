<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'umkm_id',
        'skor',
        'komentar',
        'tanggal_evaluasi'
    ];

    // Evaluation.php
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }


}
