<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Laporan extends Model
{
    protected $fillable = ['user_id', 'judul_laporan', 'deskripsi', 'foto', 'latitude', 'longitude', 'alamat_lokasi', 'status', 'jenis_sampah'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function upvotes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'upvotes');
    }
}
