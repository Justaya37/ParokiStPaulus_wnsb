<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pastor extends Model
{
    use HasFactory;

    protected $table = 'pastors';

    protected $fillable = [
        'nama_lengkap',
        'gelar_sebutan',
        'tahbisan_date',
        'tahun_mulai',
        'tahun_selesai',
        'foto',
        'keterangan',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'tahbisan_date' => 'date',
            'tahun_mulai' => 'integer',
            'tahun_selesai' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function pelayanans(): HasMany
    {
        return $this->hasMany(PastorPelayanan::class)->orderBy('tahun_mulai', 'asc');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderByRaw('CASE WHEN tahun_selesai IS NULL THEN 0 ELSE 1 END ASC')
            ->orderBy('tahun_mulai', 'desc')
            ->orderBy('tahun_selesai', 'desc')
            ->orderBy('urutan', 'asc');
    }

    public function isMasihMenjabat(): bool
    {
        return $this->tahun_selesai === null;
    }

    public function getPeriodePelayananAttribute(): string
    {
        if (!$this->tahun_mulai) {
            return '-';
        }

        if ($this->tahun_selesai === null) {
            return "{$this->tahun_mulai} – Sekarang";
        }

        return "{$this->tahun_mulai} – {$this->tahun_selesai}";
    }
}

