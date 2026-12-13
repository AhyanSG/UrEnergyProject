<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lowongan extends Model
{
    protected $table = 'lowongan';

    public $timestamps = false;

    protected $guarded = [];

    public function lamaran(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'id_lowongan');
    }

    /** Lowongan yang dibuka tampil duluan, lalu urut id (sama seperti query lama). */
    public function scopeUrut(Builder $query): Builder
    {
        return $query->orderBy('status')->orderBy('id');
    }

    public function isBuka(): bool
    {
        return $this->status === 'buka';
    }

    /** Kolom persyaratan (satu baris = satu syarat) jadi array. */
    protected function daftarSyarat(): Attribute
    {
        return Attribute::make(
            get: fn () => array_values(array_filter(
                array_map('trim', explode("\n", $this->persyaratan ?? ''))
            )),
        );
    }
}
