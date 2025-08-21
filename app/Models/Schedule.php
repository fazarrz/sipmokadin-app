<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Carbon;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kegiatan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'lokasi',
        'status',
        'users_id',
    ];

    // Relasi ke user (instruktur)
    public function instruktur()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function umkms()
    {
        return $this->belongsToMany(Umkm::class, 'schedule_umkm', 'schedule_id', 'umkm_id')
                    ->withTimestamps();
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($schedule) {
            // Hapus relasi progress
            $schedule->progresses()->delete();

            // Hapus relasi evaluation
            $schedule->evaluations()->delete();

            // Hapus pivot umkm
            $schedule->umkms()->detach();
        });
    }

    public static function booted()
    {
        static::retrieved(function ($schedule) {
            $schedule->updateStatusIfFinished();
        });
    }

    public function updateStatusIfFinished()
    {
        if ($this->status === 'terjadwal' && $this->tanggal && $this->jam_selesai) {
            $tanggalSelesai = Carbon::parse($this->tanggal . ' ' . $this->jam_selesai);
            if (Carbon::now()->greaterThanOrEqualTo($tanggalSelesai)) {
                $this->status = 'selesai';
                $this->saveQuietly();
            }
        }
    }
}
