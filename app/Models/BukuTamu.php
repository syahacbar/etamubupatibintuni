<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BukuTamu extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'buku_tamus';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nik',
        'instansi',
        'jabatan',
        'no_hp',
        'email',
        'alamat',
        'tujuan_kunjungan',
        'bertemu_dengan',
        'keperluan',
        'prioritas',
        'tanggal_kunjungan',
        'jam_kunjungan',
        'status',
        'catatan',
        'foto',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'jam_kunjungan' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function berkas()
    {
        return $this->hasMany(ArsipBerkas::class, 'buku_tamu_id');
    }

    public function statusHistories()
    {
        return $this->hasMany(StatusHistory::class, 'buku_tamu_id');
    }

    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'menunggu' => 'secondary',
            'diproses' => 'warning',
            'diterima' => 'success',
            'disposisi' => 'primary',
            'selesai' => 'dark',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'diterima' => 'Diterima',
            'disposisi' => 'Disposisi',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            default => 'Tidak Diketahui',
        };
    }

    public function getPrioritasLabelAttribute()
    {
        return match($this->prioritas) {
            'biasa' => 'Biasa',
            'penting' => 'Penting',
            'sangat penting' => 'Sangat Penting',
            default => 'Biasa',
        };
    }
}
