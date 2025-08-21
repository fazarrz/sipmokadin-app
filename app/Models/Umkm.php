<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $table = 'umkms';

    protected $fillable = [
        'user_id',
        'nama_usaha',
        'kategori',
        'pemilik',
        'alamat',
        'telepon',
        'deskripsi',
    ];

    
    public function schedules()
    {
        return $this->belongsToMany(Schedule::class, 'schedule_umkm');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
