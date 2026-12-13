<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lamaran extends Model
{
    protected $table = 'lamaran';

    // Kolom waktu di tabel lama bernama "tanggal", dan tidak ada updated_at.
    const CREATED_AT = 'tanggal';
    const UPDATED_AT = null;

    protected $fillable = ['id_lowongan', 'nama', 'email', 'link_cv'];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class, 'id_lowongan');
    }
}
